<?php

declare(strict_types=1);

namespace Src\Controllers\Api;

use Src\Core\JsonResponder;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * API JSON para busca instantânea (Live Search / Autocomplete em tempo real na Vitrine).
 */
final class CatalogApiController
{
    /**
     * GET /api/products/search?q=...&category=...&in_stock=1&limit=6
     *
     * Consumido em tempo real pela barra de busca da Vitrine (/) enquanto o usuário digita.
     *
     * Resposta esperada (200):
     * {
     *   "data": [
     *     {
     *       "id": 1, "sku": "PER-001", "name": "Teclado Mecânico RGB Switch Brown",
     *       "category": "Periféricos", "price": 349.90, "stock": 14,
     *       "image_url": "/assets/images/prod_keyboard.jpg"
     *     }
     *   ]
     * }
     */
    public function search(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return JsonResponder::notImplemented(
            $response,
            'GET /api/products/search',
            'Implemente busca parcial por nome ou SKU em produtos ativos para alimentar o autocomplete em tempo real da vitrine.'
        );
    }
}
