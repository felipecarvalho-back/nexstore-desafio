<?php

declare(strict_types=1);

namespace Src\Controllers\Api;

use Src\Core\JsonResponder;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * API JSON para ajuste rápido de estoque em tempo real no Painel Administrativo.
 */
final class StockApiController
{
    /**
     * PATCH /api/products/{id}/stock
     *
     * Payload JSON:
     * { "type": "in" | "out", "quantity": 5, "reason": "Ajuste rápido via painel" }
     *
     * @param array<string, string> $args
     */
    public function adjust(
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $args = []
    ): ResponseInterface {
        $id = $args['id'] ?? '';
        return JsonResponder::notImplemented(
            $response,
            "PATCH /api/products/{$id}/stock",
            'Execute em transação PDO com SELECT ... FOR UPDATE, impeça estoque negativo e grave em stock_movements.'
        );
    }
}
