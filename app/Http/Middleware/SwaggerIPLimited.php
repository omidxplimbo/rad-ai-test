<?php

namespace App\Http\Middleware;

use Closure;
use Core\System\Exceptions\CoreException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SwaggerIPLimited
{

    /**
     * @param Request $request
     * @param Closure $next
     * @return Application|Factory|View
     */
    public function handle(Request $request, Closure $next)
    {
        $podEnv = config('oauth.env');
        if (!empty($podEnv) && $podEnv == 'production') {

            $range = request()->ip();
            $validIps = [
                "10.20.168.11",
                "5.160.85.117",
                "213.207.202.58",
                "5.160.85.117",
                "217.146.208.130",
                "10.20.168.10",
                "127.0.0.1",
                "94.182.219.148",
                "94.182.208.233",
                "94.182.201.185",
                "94.182.208.233",
                "80.253.128.101",
                "213.207.202.58",
            ];
            if (!in_array($range, $validIps)) {
                throw new CoreException(__("error_handler.undefinedService"), 404);
            }
        }

        return $next($request);
    }
}
