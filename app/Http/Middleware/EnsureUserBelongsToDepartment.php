<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserBelongsToDepartment
{
    /**
     * Only let members of the given department (and managers) through.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $department): Response
    {
        $user = $request->user();

        abort_unless($user && ($user->is_manager || $user->department->name === $department), 403);

        return $next($request);
    }
}
