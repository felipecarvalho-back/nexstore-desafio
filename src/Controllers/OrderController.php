<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Flash;
use App\Core\Session;
use App\Core\View;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Controller MVC de Checkout e Pedidos do Cliente.
 */
final class OrderController
{
    /**
     * GET /checkout
     */
    public function checkoutPage(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        /** @var array<int|string, array<string, mixed>> $cart */
        $cart = Session::get('cart', []);
        /** @var array<string, mixed>|null $coupon */
        $coupon = Session::get('coupon');

        $subtotal = 0.0;
        foreach ($cart as $item) {
            $subtotal += ((float) ($item['price'] ?? 0)) * ((int) ($item['quantity'] ?? 0));
        }
        $discount = is_array($coupon) ? min($subtotal, (float) ($coupon['discount'] ?? 0)) : 0.0;
        $total = max(0.0, $subtotal - $discount);

        return View::render($response, 'store/checkout', [
            'pageTitle' => 'Finalizar Pedido — NexStore',
            'activeNav' => 'cart',
            'cartItems' => array_values($cart),
            'coupon' => $coupon,
            'totals' => [
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
            ],
        ]);
    }

    /**
     * POST /checkout
     * Form fields: customer_name, customer_email, coupon_code (opcional)
     *
     * Regras obrigatórias (em transação PDO única):
     * 1. Ler itens de $_SESSION['cart'] e validar customer_name / customer_email.
     * 2. Buscar produtos no MySQL com SELECT ... FOR UPDATE (ordenados por id) e recalcular preços no servidor.
     * 3. Validar produto ativo e estoque suficiente.
     * 4. Revalidar cupom dentro da transação com FOR UPDATE e incrementar coupons.used_count.
     * 5. Inserir em orders, order_items, baixar products.stock e registrar saídas em stock_movements (type = 'out').
     * 6. Limpar $_SESSION['cart'] e $_SESSION['coupon'] e redirecionar para /pedidos/{id}?created=1.
     */
    public function store(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        Flash::add('warning', 'TODO: Implementar OrderController::store() com transação PDO (SELECT ... FOR UPDATE), baixa de estoque e criação do pedido.');
        return View::redirect($response, '/checkout');
    }

    /**
     * GET /pedidos
     * Query param opcional: ?status=confirmed|cancelled
     */
    public function index(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $statusFilter = trim((string) ($request->getQueryParams()['status'] ?? ''));

        // @todo Consultar pedidos no MySQL (mais recentes primeiro) com itens, código do cupom e KPIs de summary
        $orders = [];
        $summary = [
            'confirmed_revenue' => 0.0,
            'confirmed_count' => 0,
            'cancelled_count' => 0,
        ];

        return View::render($response, 'store/orders', [
            'pageTitle' => 'Meus Pedidos — NexStore',
            'activeNav' => 'orders',
            'statusFilter' => $statusFilter,
            'orders' => $orders,
            'summary' => $summary,
            'todoHint' => 'Implemente OrderController::index() para listar os pedidos do MySQL com itens, cupom e resumo financeiro.',
        ]);
    }

    /**
     * GET /pedidos/{id}
     *
     * @param array<string, string> $args
     */
    public function show(
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $args = []
    ): ResponseInterface {
        $orderId = (int) ($args['id'] ?? 0);
        $justCreated = ($request->getQueryParams()['created'] ?? '') === '1';

        // @todo Buscar pedido completo (#$orderId) com itens e código do cupom (retornar 404 se não existir)
        $order = null;

        return View::render($response, 'store/order_detail', [
            'pageTitle' => "Pedido #{$orderId} — NexStore",
            'activeNav' => 'orders',
            'orderId' => $orderId,
            'order' => $order,
            'justCreated' => $justCreated,
            'todoHint' => "Implemente OrderController::show() para carregar os dados e itens do pedido #{$orderId} no MySQL.",
        ]);
    }

    /**
     * POST /pedidos/{id}/cancelar
     *
     * Regras obrigatórias (em transação PDO):
     * 1. Bloquear pedido com SELECT ... FOR UPDATE; impedir duplo cancelamento se já estiver 'cancelled'.
     * 2. Atualizar status = 'cancelled' e cancelled_at = NOW().
     * 3. Estornar quantidades em products.stock e gravar stock_movements (type = 'reversal').
     * 4. Se o pedido usou cupom, decrementar coupons.used_count (mínimo 0).
     *
     * @param array<string, string> $args
     */
    public function cancel(
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $args = []
    ): ResponseInterface {
        $orderId = (int) ($args['id'] ?? 0);
        $data = (array) ($request->getParsedBody() ?? []);
        $redirectTo = (string) ($data['redirect_to'] ?? "/pedidos/{$orderId}");

        Flash::add('warning', "TODO: Implementar OrderController::cancel() para cancelar o pedido #{$orderId} e estornar o estoque em transação PDO.");
        return View::redirect($response, str_starts_with($redirectTo, '/') ? $redirectTo : '/pedidos');
    }
}
