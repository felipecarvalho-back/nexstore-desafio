<?php

declare(strict_types=1);

namespace App\Core;

use Psr\Http\Message\ResponseInterface;

final class JsonResponder
{
    /**
     * Escreve um payload JSON na Response PSR-7 do Slim 4.
     *
     * @param array<string, mixed> $payload
     */
    public static function json(
        ResponseInterface $response,
        array $payload,
        int $status = 200
    ): ResponseInterface {
        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            $json = '{"error":"json_encode_failed","message":"Falha ao serializar resposta JSON."}';
            $status = 500;
        }

        $response->getBody()->write($json);

        return $response
            ->withHeader('Content-Type', 'application/json; charset=utf-8')
            ->withStatus($status);
    }

    /**
     * Resposta padrão (HTTP 501) para endpoints do desafio ainda não implementados.
     */
    public static function notImplemented(
        ResponseInterface $response,
        string $endpoint,
        string $hint
    ): ResponseInterface {
        return self::json($response, [
            'error' => 'not_implemented',
            'endpoint' => $endpoint,
            'message' => 'Endpoint ainda não implementado. Este faz parte do desafio!',
            'hint' => $hint,
        ], 501);
    }
}
