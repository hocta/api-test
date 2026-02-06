<?php

namespace Infrastructure\Http;

class Response
{
    public static function json($data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    public static function error(string $message, int $statusCode, array $errors = []): void
    {
        $payload = ['error' => $message];

        if (!empty($errors)) {
            $payload['details'] = $errors;
        }

        self::json($payload, $statusCode);
    }
}
