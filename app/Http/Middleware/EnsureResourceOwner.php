<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureResourceOwner
{
    public function handle(Request $request, Closure $next, string $parameter='user_id'): Response
    {
        $user=$request->user();
        $resource=$request->route($parameter);
        $ownerId=is_object($resource) ? ($resource->user_id ?? $resource->owner_id) : null;
        if (!$user || ($ownerId !== null && (int)$ownerId !== (int)$user->id)) return response()->json(['message'=>'You may only access your own resources.'],403);
        return $next($request);
    }
}
