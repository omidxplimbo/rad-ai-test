<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Core\System\Exceptions\CoreException;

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
            throw new CoreException("لطفا نام کاربری و رمز را وارد نمایید");
        }

        if($username != "pod.headless.cms"){
            throw new CoreException("نام کاربری ارسال شده صحیح نمی‌باشد");
        }


        if($password != "Cms-AttRes@#$1404"){
            throw new CoreException("رمز عبور ارسال شده صحیح نمی‌باشد");
        }


        return $next($request);
    }
}
