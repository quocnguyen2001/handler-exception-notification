<?php

namespace QuocNguyen\HandlerExceptionNotification\Providers;

use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Support\ServiceProvider;
use QuocNguyen\HandlerExceptionNotification\Contracts\Notification;
use QuocNguyen\HandlerExceptionNotification\Drivers\Telegram;
use QuocNguyen\HandlerExceptionNotification\Exceptions\Handler as HandlerPackage;
use QuocNguyen\HandlerExceptionNotification\Notification as NotificationDefault;

class HandlerExceptionNotificationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(EventServiceProvider::class);
        $this->app->singleton(ExceptionHandler::class, HandlerPackage::class);
        $this->app->singleton(Notification::class, NotificationDefault::class);

        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'handler-exception-notification');
    }

    public function boot(): void
    {
        $this->app->booted(function () {
            $notificationManager = $this->app->make(Notification::class);
            $notificationManager->register(Telegram::class);
        });
    }
}
