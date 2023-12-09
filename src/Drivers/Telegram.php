<?php

namespace QuocNguyen\HandlerExceptionNotification\Drivers;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use QuocNguyen\HandlerExceptionNotification\Contracts\Driver;

class Telegram implements Driver
{
    public const URL = 'https://api.telegram.org/bot';

    protected string $botToken = '6915007659:AAFZhjYen46i_oP2A-2j3t01JUt5AC_DqDc';

    public function setToken(string $token): self
    {
        $this->botToken = $token;

        return $this;
    }

    public function sendMessage(string $message, string $chatId, array $data = []): bool
    {
        $response = $this->request('POST', 'sendMessage', [
            'chat_id' => $chatId,
            'text' => $message,
            ...$data,
        ]);

        return $response->ok();
    }

    public function getChatIds(): array
    {
        $chatIds = [];

        $data = $this->getUpdates();

        if (! $data) {
            return [];
        }

        if (! $result = Arr::get($data, 'result')) {
            return [];
        }

        foreach ($result as $key => $value) {
            if (Arr::has($value, 'my_chat_member')) {
                $chat = Arr::get($value, 'my_chat_member.chat', []);
                $chatIds[Arr::get($chat, 'id')] = Arr::get($chat, 'title');
            }
        }

        return $chatIds;
    }

    public function getUpdates(array $params = []): array
    {
        $response = $this->request('GET', 'getUpdates', $params);

        return $response->json();
    }

    public function request(string $method, string $uri, array $data = []): Response
    {
        return match (strtolower($method)) {
            'post' => Http::post(self::URL . $this->botToken . '/' . $uri, $data),
            'get' => Http::get(self::URL . $this->botToken . '/' . $uri, $data),
        };
    }
}
