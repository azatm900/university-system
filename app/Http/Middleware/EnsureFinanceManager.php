<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureFinanceManager
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403);
        }

        // المدير العام يحتفظ بصلاحياته الحالية.
        if ($user->role === UserRole::Admin) {
            return $next($request);
        }

        // يجب أن يكون المستخدم من وحدة المالية ومديراً معيناً.
        if (
            $user->role !== UserRole::Finance ||
            !$user->financeManagerAssignment()->exists()
        ) {
            abort(403, 'ليس لديك صلاحية الوصول إلى إدارة وحدة المالية.');
        }

        return $next($request);
    }
}