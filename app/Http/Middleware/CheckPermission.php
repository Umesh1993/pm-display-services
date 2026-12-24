<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Blocks disabled accounts and checks the module permission. */
class CheckPermission
{
    public function handle(Request $request, Closure $next, ?string $permission = null)
    {
        $user = $request->user();
        abort_unless($user?->is_active, 403, 'Your account is disabled.');

        if ($request->route('resource')) {
            $resource = $request->route('resource');
            $config = config("admin.resources.$resource") ?? abort(404);
            $permission = $config['permission'] ?? ($resource === 'sections' ? 'about' : $resource);
        }
        abort_if($permission && ! $user->hasPermission($permission), 403);

        return $next($request);
    }
}
