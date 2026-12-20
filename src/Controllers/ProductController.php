<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\JsonResponder;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * @todo Implementar gestão de produtos e movimentação de estoque (Slim 4 / PSR-7).
 * Dica: leia query params com $request->getQueryParams() e JSON com $request->getParsedBody().
 * Recomendação Pleno: delegue regras para App\Services\ProductService
 * e consultas SQL para App\Repositories\ProductRepository.
 */
final class ProductController
{
    /**
     * GET /api/products
     *
     * Query params opcionais:
     * - search: busca parcial por nome ou SKU
     * - category: filtro exato por categoria
     * - in_stock: "1" ou "true" para listar apenas stock > 0
     * - include_inactive: "1" ou "true" para incluir active = 0 (usado em /admin/produtos)
     * - sort: "newest" | "price_asc" | "price_desc" | "name_asc"
     *
     * Resposta esperada (200):
     * {
     *   "data": [
     *     {
     *       "id": 1, "sku": "PER-001", "name": "...", "category": "...",
     *       "description": "...", "price": 349.90, "stock": 14, "active": true
     *     }
     *   ],
     *   "categories": ["Hardware", "Mobiliário", "Monitores", "Periféricos", "Áudio"]
     * }
     */
    public function index(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return JsonResponder::notImplemented(
            $response,
            'GET /api/products',
            'Implemente listagem com filtros search, category, in_stock, include_inactive e sort.'
        );
    }

    /**
     * GET /api/products/{id}
     *
     * Usado pela página de detalhes do produto (/produtos/{id}).
     * Retornar HTTP 404 se o produto não existir.
     *
     * Resposta esperada (200):
     * {
     *   "data": {
     *     "id": 1, "sku": "PER-001", "name": "...", "category": "...",
     *     "description": "...", "price": 349.90, "stock": 14, "active": true
     *   },
     *   "related": [ ...até 4 produtos ativos da mesma categoria ou outros ]
     * }
     *
     * @param array<string, string> $args
     */
    public function show(
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $args = []
    ): ResponseInterface {
        $id = $args['id'] ?? '';
        return JsonResponder::notImplemented(
            $response,
            "GET /api/products/{$id}",
            'Retorne os detalhes do produto (404 se não existir) e até 4 produtos relacionados.'
        );
    }

    /**
     * POST /api/products
     *
     * Payload JSON:
     * {
     *   "sku": "PER-010", "name": "Mousepad XL", "category": "Periféricos",
     *   "description": "...", "price": 89.90, "stock": 10
     * }
     *
     * Regras:
     * - Validar campos obrigatórios, price > 0, stock >= 0 e unicidade de SKU (409 se duplicado).
     * - Se stock > 0, registrar movimentação inicial em `stock_movements` (type = 'in').
     * - Usar transação PDO para garantir atomicidade.
     * - Retornar HTTP 201 com { "message": "...", "data": { ...produto criado } }.
     */
    public function store(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return JsonResponder::notImplemented(
            $response,
            'POST /api/products',
            'Valide os campos, verifique SKU único (409), crie o produto e grave a entrada inicial em stock_movements.'
        );
    }

    /**
     * PATCH /api/products/{id}/stock
     *
     * Payload JSON:
     * { "type": "in" | "out", "quantity": 5, "reason": "Reposição do fornecedor" }
     *
     * Regras:
     * - Produto deve existir (404 caso contrário).
     * - quantity deve ser inteiro positivo (> 0) e reason obrigatório (422).
     * - Em transação com SELECT ... FOR UPDATE, impedir que stock fique negativo em saídas (409).
     * - Atualizar products.stock e inserir registro correspondente em stock_movements.
     * - Retornar HTTP 200 com { "message": "...", "data": { ...produto atualizado } }.
     *
     * @param array<string, string> $args
     */
    public function adjustStock(
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $args = []
    ): ResponseInterface {
        $id = $args['id'] ?? '';
        return JsonResponder::notImplemented(
            $response,
            "PATCH /api/products/{$id}/stock",
            'Execute em transação PDO com lock (FOR UPDATE), impeça estoque negativo e registre em stock_movements.'
        );
    }
}
