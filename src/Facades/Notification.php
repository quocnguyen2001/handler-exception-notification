<?php

namespace QuocNguyen\HandlerExceptionNotification\Facades;

use Illuminate\Support\Facades\Facade;
use QuocNguyen\HandlerExceptionNotification\Contracts\Driver;
use QuocNguyen\HandlerExceptionNotification\Notification as NotificationDefault;

/**
 * @method static void register(Driver $driver)
 * @method static Driver driver(string $name)
 */
class Notification extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return NotificationDefault::class;
    }
}
