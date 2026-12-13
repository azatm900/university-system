<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFinanceEmployee
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            !$user ||
            $user->role !== UserRole::Finance ||
            $user->financeManagerAssignment()->exists()
        ) {
            abort(403, 'هذه الصفحة مخصصة لموظفي وحدة المالية.');
        }

        return $next($request);
    }
}
