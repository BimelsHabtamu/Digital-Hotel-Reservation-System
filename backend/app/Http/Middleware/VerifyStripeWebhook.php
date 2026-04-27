<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Preserve the raw request body for Stripe webhook signature verification.
 * Stripe::constructEvent() needs the exact raw payload bytes.
 */
class VerifyStripeWebhook
{
    public function handle(Request $request, Closure $next)
    {
        // getContent() already returns raw body — nothing extra needed in Laravel
        // This middleware is a placeholder for any pre-processing you want to add
        return $next($request);
    }
}
