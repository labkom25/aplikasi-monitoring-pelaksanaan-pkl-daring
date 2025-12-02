<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

use App\Models\Visit;

class LogVisit
{
    /**
     * Routes that should skip handle.
     *
     * @var array
     */
    protected $except = [
        '/auth/v1/login',
    ];

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if(!($request->server('REQUEST_METHOD') == 'POST' && $request->server('PATH_INFO') == '/auth/v1/login')){
            Visit::create([
                'url' => url()->current(),
                'ip' => $request->ip(),
                'useragent' => $request->server('HTTP_USER_AGENT')
            ]);
        }

        return $next($request);
    }
}
