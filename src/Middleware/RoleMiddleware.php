<?php

namespace App\Middleware;

use App\Utils\Auth;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, array $roles = []): ?Response
    {
        if (empty($roles)) {
            return null; // No specific roles required
        }

        if (!Auth::hasAnyRole($roles)) {
            $response = new Response("Access denied. Required roles: " . implode(', ', $roles), 403);
            return $response;
        }

        return null;
    }
}
