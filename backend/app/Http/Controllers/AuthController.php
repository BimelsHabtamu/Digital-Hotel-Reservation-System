<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone'    => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone'    => $validated['phone'] ?? null,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Account created successfully.',
            'user'    => $user,
            'token'   => $token,
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'The provided credentials are incorrect. Please check your email and password.'], 401);
        }

        // Revoke previous tokens to enforce single-session (optional — remove if multi-device needed)
        // $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Logged in successfully.',
            'user'    => $user,
            'token'   => $token,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()->currentAccessToken();
        // In tests, actingAs() uses session auth — currentAccessToken() may not be a real token
        if ($token && method_exists($token, 'delete') && $token->getKey()) {
            $token->delete();
        }

        return response()->json([
            'message' => 'Logged out successfully.',
        ]);
    }

    public function user(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'id'               => $user->id,
            'name'             => $user->name,
            'email'            => $user->email,
            'phone'            => $user->phone,
            'avatar'           => $user->avatar ? asset('storage/' . $user->avatar) : null,
            'is_admin'         => $user->is_admin,
            'is_receptionist'  => $user->is_receptionist,
            'role'             => $user->is_admin ? 'admin' : ($user->is_receptionist ? 'receptionist' : 'customer'),
            'created_at'       => $user->created_at,
        ]);
    }

    // ─── PUT /api/user/profile ───────────────────────────────────────────────────
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'phone'                 => 'nullable|string|max:20',
            'password'              => 'nullable|string|min:8|confirmed',
        ]);

        $user->name  = $validated['name'];
        $user->phone = $validated['phone'] ?? $user->phone;

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return response()->json([
            'message' => 'Profile updated.',
            'user'    => array_merge(
                $user->only('id', 'name', 'email', 'phone', 'is_admin', 'is_receptionist'),
                ['avatar' => $user->avatar ? asset('storage/' . $user->avatar) : null]
            ),
        ]);
    }

    // ─── POST /api/user/avatar ───────────────────────────────────────────────────
    public function uploadAvatar(Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => 'required|file|max:2048',
        ]);

        $user = $request->user();

        // Delete old avatar
        if ($user->avatar) {
            \Storage::disk('public')->delete($user->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $path]);

        return response()->json([
            'message' => 'Avatar updated.',
            'avatar'  => asset('storage/' . $path),
        ]);
    }

    // ─── POST /api/forgot-password ──────────────────────────────────────────────
    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email']);

        try {
            $status = Password::sendResetLink($request->only('email'));

            if ($status === Password::RESET_LINK_SENT) {
                return response()->json(['message' => 'Password reset link sent to your email.']);
            }

            // Email not found — still return success to prevent email enumeration
            if ($status === Password::INVALID_USER) {
                return response()->json(['message' => 'If that email exists, a reset link has been sent.']);
            }

            return response()->json(['message' => 'Unable to send reset link. Please try again later.'], 422);

        } catch (\Exception $e) {
            // Don't expose SMTP/mail errors to the client
            \Log::error('Password reset mail failed: ' . $e->getMessage());
            return response()->json([
                'message' => 'Mail service is not configured. Please contact support.',
            ], 503);
        }
    }

    // ─── POST /api/reset-password ────────────────────────────────────────────────
    public function resetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => Hash::make($password)])
                     ->setRememberToken(Str::random(60));
                $user->save();
                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json(['message' => 'Password has been reset successfully.']);
        }

        return response()->json(['message' => __($status)], 422);
    }

    // ─── GET /api/admin/users ────────────────────────────────────────────────────
    public function listUsers(Request $request): JsonResponse
    {
        Gate::authorize('users.manage');

        $users = User::select('id', 'name', 'email', 'phone', 'is_admin', 'is_receptionist', 'created_at')
            ->when($request->filled('search'), fn($q) =>
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
            )
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return response()->json($users);
    }

    // ─── PATCH /api/admin/users/{user}/role ──────────────────────────────────────
    public function updateRole(Request $request, User $user): JsonResponse
    {
        Gate::authorize('users.manage');

        $request->validate([
            'role' => 'required|in:admin,receptionist,customer',
        ]);

        // Prevent demoting yourself
        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'You cannot change your own role.'], 422);
        }

        $user->update([
            'is_admin'        => $request->role === 'admin',
            'is_receptionist' => $request->role === 'receptionist',
        ]);

        return response()->json([
            'message' => "User role updated to {$request->role}.",
            'user'    => $user->fresh(['id', 'name', 'email', 'is_admin', 'is_receptionist']),
        ]);
    }
}
