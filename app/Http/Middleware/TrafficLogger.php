<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\TrafficLog;

class TrafficLogger
{
    public function handle(Request $request, Closure $next)
    {
        TrafficLog::create([
            'user_id' => optional($request->user())->id ?? ($request->has('email') ? $request->email : null),
            'ip' => $request->ip(),
            'url' => optional($request->route())->getName() ?? $request->fullUrl(),
            'method' => $request->method(),
            'user_agent' => $request->userAgent(),
            'location' => null,
        ]);
        return $next($request);
    }
}
