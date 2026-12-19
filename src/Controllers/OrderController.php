<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;

/**
 * @todo Implementar criação, listagem e cancelamento transacional de pedidos.
 */
final class OrderController
{
    /**
     * GET /api/orders
     *
     * Query params opcionais:
     * - status: "confirmed" | "cancelled"
     *
     * Resposta esperada (200):
     * {
     *   "data": [
     *     {
     *       "id": 1,
     *       "customer_name": "Ana Carolina Souza",
     *       "customer_email": "ana.souza@example.com",
     *       "coupon_code": "DESC50",
     *       "subtotal": 579.8,
     *       "discount": 50.0,
     *       "total": 529.8,
     *       "status": "confirmed",
     *       "created_at": "2026-12-17 10:00:00",
     *       "cancelled_at": null,
     *       "items": [
     *         { "product_id": 1, "sku": "PER-001", "product_name": "...", "quantity": 1, "unit_price": 349.9, "line_total": 349.9 }
     *       ]
     *     }
     *   ],
     *   "summary": {
     *     "confirmed_count": 1,
     *     "cancelled_count": 1,
     *     "confirmed_revenue": 529.8
     *   }
     * }
     */
    public function index(Request $request): void
    {
        Response::notImplemented(
            'GET /api/orders',
            'Retorne os pedidos (mais recentes primeiro) com seus itens, código do cupom e o objeto summary para os KPIs.'
        );
    }

    /**
     * POST /api/orders
     *
     * Payload JSON:
     * {
     *   "customer_name": "João Silva",
     *   "customer_email": "joao@example.com",
     *   "coupon_code": "BEMVINDO10", // opcional (null ou string vazia)
     *   "items": [
     *     { "product_id": 1, "quantity": 2 }
     *   ]
     * }
     *
     * Regras obrigatórias (em transação PDO única):
     * 1. Validar nome, e-mail válido e lista não vazia de itens com quantity > 0 (agrupar product_id repetido).
     * 2. Nunca confiar em preços/totais vindos do front-end — buscar sempre do banco!
     * 3. Buscar produtos com SELECT ... FOR UPDATE (em ordem crescente de id para evitar deadlock).
     * 4. Validar que produto existe, está ativo e possui estoque suficiente (senão rollback + 409/422).
     * 5. Se houver coupon_code, validar novamente dentro da transação com FOR UPDATE e incrementar used_count.
     * 6. Inserir em orders, order_items, decrementar products.stock e registrar saídas em stock_movements (type = 'out').
     * 7. Retornar HTTP 201 com { "message": "...", "data": { ...pedido completo com items } }.
     */
    public function store(Request $request): void
    {
        Response::notImplemented(
            'POST /api/orders',
            'Implemente criação transacional: lock nos produtos (FOR UPDATE), recálculo de valores, validação do cupom e baixa de estoque.'
        );
    }

    /**
     * POST /api/orders/{id}/cancel
     *
     * Regras obrigatórias (em transação PDO):
     * 1. Buscar pedido com FOR UPDATE; se não existir, 404.
     * 2. Se já estiver cancelled, retornar 409 (não estornar estoque duas vezes!).
     * 3. Alterar status para 'cancelled' e preencher cancelled_at = NOW().
     * 4. Para cada item em order_items, devolver quantidade ao products.stock e gravar
     *    em stock_movements (type = 'reversal', order_id = pedido.id).
     * 5. Opcional (diferencial Pleno): se o pedido usou cupom, decrementar coupons.used_count (mínimo 0).
     * 6. Retornar HTTP 200 com { "message": "...", "data": { ...pedido atualizado } }.
     */
    public function cancel(Request $request): void
    {
        $id = $request->param('id');
        Response::notImplemented(
            "POST /api/orders/{$id}/cancel",
            'Execute em transação PDO, valide status atual (409 se já cancelado), estorne estoque e grave reversal em stock_movements.'
        );
    }
}
