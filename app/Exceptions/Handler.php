<?php

namespace App\Exceptions;

use App\Services\ResponseUtil;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });


        $this->renderable(function(\Exception $e, $request) {
            if($request->expectsJson()){
                return $this->handleException($request, $e);
            }
        });
    }


    public function handleException($request, \Exception $exception)
    {
        if ($exception instanceof MethodNotAllowedHttpException) {
            return Response::json(ResponseUtil::makeError('The specified method for the request is invalid!'), 405);
        }

        if ($exception instanceof NotFoundHttpException) {
            return Response::json(ResponseUtil::makeError('The URL cannot be found!'), 404);
        }

        if ($exception instanceof AuthenticationException) {
            return Response::json(ResponseUtil::makeError("Authentication failed!"),  401);
        }

        if ($exception instanceof ValidationException) {
            $message = Arr::first(Arr::flatten($exception->errors()));
            return Response::json(ResponseUtil::makeError($message,$exception->errors()),  422);
        }

        if ($exception instanceof \HttpException) {
            return Response::json(ResponseUtil::makeError($exception->getMessage()),  $exception->getStatusCode());
        }

        return Response::json(ResponseUtil::makeError($exception->getMessage()),500);

    }
}
