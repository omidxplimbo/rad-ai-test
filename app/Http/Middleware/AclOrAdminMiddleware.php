<?php

namespace App\Http\Middleware;

use Closure;
use Core\System\Http\Middleware\AclHandler;
use Core\System\Http\Middleware\AdminHandler;
use Illuminate\Http\Request;

class AclOrAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            $response = app(AclHandler::class)->handle($request, function ($request) {
                return null;
            });

            if (!is_null($response)) {
                app(AdminHandler::class)->handle($request, $next);
            }

        } catch (\Exception $exception) {
            if ($exception->getCode() == 400) {
                app(AdminHandler::class)->handle($request, $next);
            }
        }

        return $next($request);
    }
}
