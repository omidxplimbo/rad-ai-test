<?php

namespace App\Exceptions;

use Core\System\Exceptions\CoreException;
use Fanap\Platform\traits\Logger;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class Handler extends ExceptionHandler
{
    use Logger;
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
    public function report(Throwable $exception)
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
    public function render($request, Throwable $exception)
    {
        // check query exception
        DatabaseExceptionReporter::reportIfDatabaseError($exception);

        if (!($exception instanceof CoreException) && !($exception instanceof ValidationException) && env('APP_ENV') != 'local') {
            $this->logException($exception);
            if ($exception instanceof HttpExceptionInterface && $exception->getStatusCode() == 404) {
                throw new CoreException(__("error_handler.undefinedService"), 404);
            }
            if ($exception instanceof HttpExceptionInterface && $exception->getStatusCode() == 405) {
                throw new CoreException(__("error_handler.undefinedService"), 404);
            }
            throw new CoreException(__("error_handler.undefinedError"), 999);
        }
        return parent::render($request, $exception);
    }
}
