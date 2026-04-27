<?php

namespace App\Http\Controllers;

use App\Models\User;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    private function googleDriver()
    {
        return Socialite::driver('google')
            ->stateless()
            ->redirectUrl(env('GOOGLE_REDIRECT_URI', 'http://127.0.0.1:8000/api/auth/google/callback'));
    }

    public function redirectToGoogle()
    {
        return $this->googleDriver()->redirect();
    }

    public function handleGoogleCallback()
    {
        $frontendUrl = env('FRONTEND_URL', 'http://localhost:5173');

        try {
            $googleUser = $this->googleDriver()->user();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Google OAuth failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect($frontendUrl . '/auth/google/callback?error=oauth_failed');
        }

        // Find by google_id first, then by email
        $user = User::where('google_id', $googleUser->getId())->first()
            ?? User::where('email', $googleUser->getEmail())->first();

        if ($user) {
            if (!$user->google_id) {
                $user->update(['google_id' => $googleUser->getId()]);
            }
        } else {
            $user = User::create([
                'name'      => $googleUser->getName(),
                'email'     => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'password'  => null,
            ]);
        }

        $user->tokens()->delete();
        $token = $user->createToken('google-auth')->plainTextToken;

        return redirect(
            $frontendUrl . '/auth/google/callback'
            . '?token=' . urlencode($token)
            . '&user=' . urlencode(json_encode([
                'id'              => $user->id,
                'name'            => $user->name,
                'email'           => $user->email,
                'is_admin'        => (bool) $user->is_admin,
                'is_receptionist' => (bool) $user->is_receptionist,
            ]))
        );
    }
}
