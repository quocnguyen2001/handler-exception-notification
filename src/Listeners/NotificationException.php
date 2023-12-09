<?php

namespace QuocNguyen\HandlerExceptionNotification\Listeners;

use QuocNguyen\HandlerExceptionNotification\Drivers\Telegram;
use QuocNguyen\HandlerExceptionNotification\Events\BeforeHandlerException;
use QuocNguyen\HandlerExceptionNotification\Facades\Notification;

class NotificationException
{
    public function handle(BeforeHandlerException $event): void
    {
        $request = $event->request;
        $e = $event->throwable;

        $data = [
            'message' => $e->getMessage(),
            'url' => $request->url(),
            'method' => $request->method(),
            'ip' => $request->ip(),
            'formData' => json_encode($request->input()),
            'filePath' => $e->getFile(),
            'exceptionType' => $e::class,
        ];

        $view = view('handler-exception-notification::handler-logs.telegram', $data)->render();

        Notification::driver(Telegram::class)->sendMessage($view, '-4069378827', [
            'parse_mode' => 'HTML',
        ]);
    }
}
