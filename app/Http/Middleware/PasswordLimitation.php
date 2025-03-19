<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PasswordLimitation
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $username = request()->header("username");

        $password = request()->header("password");

        if(empty($username) || empty($password)){
            return (object)[
                'hasError' => true,
                "message" => ["لطفا نام کاربری و رمز را وارد نمایید"],
                'result' => [],
            ];
        }

        if($username != "pod.headless.cms"){
            return (object)[
                'hasError' => true,
                "message" => ["نام کاربری ارسال شده صحیح نمی‌باشد"],
                'result' => [],
            ];
        }


        if($password != "Cms-AttRes@#$1404"){
            return (object)[
                'hasError' => true,
                "message" => ["رمز عبور ارسال شده صحیح نمی‌باشد"],
                'result' => [],
            ];
        }


        return $next($request);
    }
}
