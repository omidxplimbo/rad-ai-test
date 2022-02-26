<?php

namespace App\Exceptions;

use Core\System\Exceptions\CoreException;
use Exception;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Report or log an exception.
     *
     * @param \Exception $exception
     * @return void
     */
    public function report(Exception $exception)
    {
        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Exception $exception
     * @return \Illuminate\Http\Response
     */
    public function render($request, Exception $exception)
    {
        // if (!($exception instanceof CoreException)) {
        //     if (env('APP_ENV') != 'local') {
        //         $requestLogFileException = storage_path('logs/requestLogger_exception.log');
        //         shell_exec("echo 'message:" . json_encode($exception->getMessage(), true) . "' >> " . $requestLogFileException);
        //         throw new CoreException(__("error_handler.undefinedError"));
        //     }

        // }
        return parent::render($request, $exception);
    }
}
