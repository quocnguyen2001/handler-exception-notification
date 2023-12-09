<?php

namespace QuocNguyen\HandlerExceptionNotification\Contracts;

interface Notification
{
    public function register(string $driver): self;

    public function driver(string $name): Driver;
}
