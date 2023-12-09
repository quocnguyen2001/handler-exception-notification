<?php

namespace QuocNguyen\HandlerExceptionNotification\Contracts;

use Illuminate\Http\Client\Response;

interface Driver
{
    public function sendMessage(string $message, string $chatId, array $data): bool;

    public function getChatIds(): array;

    public function request(string $method, string $uri, array $data): Response;
}
