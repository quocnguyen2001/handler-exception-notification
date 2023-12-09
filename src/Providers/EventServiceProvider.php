<?php

namespace QuocNguyen\HandlerExceptionNotification\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use QuocNguyen\HandlerExceptionNotification\Events\BeforeHandlerException;
use QuocNguyen\HandlerExceptionNotification\Listeners\NotificationException;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        BeforeHandlerException::class => [
            NotificationException::class,
        ],
    ];
}
