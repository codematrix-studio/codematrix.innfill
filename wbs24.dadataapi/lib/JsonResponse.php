<?php
namespace Wbs24\Dadataapi;

class JsonResponse
{
    /** Кодирует JSON безопасно для ошибочной HTML-интерпретации. */
    public static function encode(array $data): string
    {
        return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    }

    public static function send(array $response): void
    {
        header('Content-Type: application/json; charset=utf-8');
        http_response_code($response['status']);
        echo self::encode($response['data']);
    }
}
