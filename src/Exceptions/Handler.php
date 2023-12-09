<?php

namespace QuocNguyen\HandlerExceptionNotification\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use QuocNguyen\HandlerExceptionNotification\Events\BeforeHandlerException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            BeforeHandlerException::dispatch($e, request());
        });
    }
}
