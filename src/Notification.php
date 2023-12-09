<?php

namespace QuocNguyen\HandlerExceptionNotification;

use QuocNguyen\HandlerExceptionNotification\Contracts\Driver;

class Notification implements Contracts\Notification
{
    protected array $drivers = [];

    public function register(string $driver): self
    {
        $this->drivers[] = $driver;

        return $this;
    }

    public function driver(string $name): Driver
    {
        return app($name);
    }
}
