<?php

namespace QuocNguyen\HandlerExceptionNotification\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Http\Request;
use Throwable;

class BeforeHandlerException
{
    use Dispatchable;

    public function __construct(public Throwable $throwable, public Request $request)
    {

    }
}
