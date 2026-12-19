<?php

declare(strict_types=1);

namespace App\Core;

final class Response
{
    /**
     * Envia resposta JSON padronizada.
     *
     * @param array<string, mixed> $data
     */
    public static function json(array $data, int $status = 200): void
    {
        if (!headers_sent()) {
            http_response_code($status);
            header('Content-Type: application/json; charset=utf-8');
        }

        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Resposta padrão (HTTP 501) para endpoints do desafio ainda não implementados.
     */
    public static function notImplemented(string $endpoint, string $hint): void
    {
        self::json([
            'error' => 'not_implemented',
            'endpoint' => $endpoint,
            'message' => 'Endpoint ainda não implementado. Este faz parte do desafio!',
            'hint' => $hint,
        ], 501);
    }
}
