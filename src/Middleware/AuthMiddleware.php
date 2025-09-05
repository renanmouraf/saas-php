<?php

namespace App\Middleware;

use App\Utils\Auth;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;

class AuthMiddleware
{
    public function handle(Request $request, array $roles = []): ?RedirectResponse
    {
        if (!Auth::check()) {
            return new RedirectResponse('/login');
        }

        return null;
    }
}
