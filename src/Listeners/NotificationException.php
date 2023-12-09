<?php

namespace QuocNguyen\HandlerExceptionNotification\Listeners;

use QuocNguyen\HandlerExceptionNotification\Drivers\Telegram;
use QuocNguyen\HandlerExceptionNotification\Events\BeforeHandlerException;
use QuocNguyen\HandlerExceptionNotification\Facades\Notification;

class NotificationException
{
    public function handle(BeforeHandlerException $event): void
    {
        Notification::driver(Telegram::class)->sendMessage($event->throwable->getMessage(), '-4069378827');
    }
}
