<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Flash;
use App\Core\Session;
use App\Core\View;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Controller MVC do Carrinho de Compras (persistido em $_SESSION['cart'] e $_SESSION['coupon']).
 *
 * Formato sugerido para cada item em $_SESSION['cart']:
 * [
 *   product_id => [
 *     'product_id' => 1, 'sku' => 'PER-001', 'name' => '...', 'category' => '...',
 *     'price' => 349.90, 'stock' => 14, 'quantity' => 2
 *   ]
 * ]
 */
final class CartController
{
    /**
     * GET /carrinho
     */
    public function index(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        /** @var array<int|string, array<string, mixed>> $cart */
        $cart = Session::get('cart', []);
        /** @var array<string, mixed>|null $coupon */
        $coupon = Session::get('coupon');

        $queryCoupon = trim((string) ($request->getQueryParams()['coupon'] ?? ''));

        $subtotal = 0.0;
        foreach ($cart as $item) {
            $subtotal += ((float) ($item['price'] ?? 0)) * ((int) ($item['quantity'] ?? 0));
        }
        $discount = is_array($coupon) ? min($subtotal, (float) ($coupon['discount'] ?? 0)) : 0.0;
        $total = max(0.0, $subtotal - $discount);

        return View::render($response, 'store/cart', [
            'pageTitle' => 'Carrinho de Compras — NexStore',
            'activeNav' => 'cart',
            'cartItems' => array_values($cart),
            'coupon' => $coupon,
            'prefillCoupon' => $queryCoupon !== '' ? strtoupper($queryCoupon) : (string) ($coupon['code'] ?? ''),
            'totals' => [
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
            ],
            'todoHint' => 'Implemente CartController (add, update, remove, clear, applyCoupon) validando estoque atual no MySQL e salvando itens em $_SESSION[\'cart\'].',
        ]);
    }

    /**
     * POST /carrinho/adicionar
     * Form fields: product_id, quantity, redirect_to (opcional)
     */
    public function add(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $data = (array) ($request->getParsedBody() ?? []);
        $productId = (int) ($data['product_id'] ?? 0);
        $redirectTo = (string) ($data['redirect_to'] ?? '/carrinho');

        // @todo Buscar produto no MySQL, validar se está ativo e se há estoque >= quantidade total no carrinho,
        //       salvar em $_SESSION['cart'] e revalidar/limpar $_SESSION['coupon'].
        Flash::add('warning', "TODO: Implementar CartController::add() para adicionar o produto #{$productId} na sessão (\$_SESSION['cart']).");

        return View::redirect($response, str_starts_with($redirectTo, '/') ? $redirectTo : '/carrinho');
    }

    /**
     * POST /carrinho/atualizar
     * Form fields: product_id, quantity (ou delta)
     */
    public function update(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        // @todo Atualizar quantidade do item em $_SESSION['cart'] respeitando o estoque do banco
        Flash::add('warning', 'TODO: Implementar CartController::update() para alterar a quantidade do item na sessão.');
        return View::redirect($response, '/carrinho');
    }

    /**
     * POST /carrinho/remover
     * Form fields: product_id
     */
    public function remove(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        // @todo Remover o product_id de $_SESSION['cart'] e revalidar cupom
        Flash::add('warning', 'TODO: Implementar CartController::remove() para remover o item do carrinho.');
        return View::redirect($response, '/carrinho');
    }

    /**
     * POST /carrinho/limpar
     */
    public function clear(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        Session::remove('cart');
        Session::remove('coupon');
        Flash::add('info', 'Carrinho esvaziado.');
        return View::redirect($response, '/carrinho');
    }

    /**
     * POST /carrinho/cupom
     * Form fields: coupon_code, redirect_to (opcional)
     */
    public function applyCoupon(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $data = (array) ($request->getParsedBody() ?? []);
        $code = strtoupper(trim((string) ($data['coupon_code'] ?? '')));
        $redirectTo = (string) ($data['redirect_to'] ?? '/carrinho');

        // @todo Validar cupom no MySQL (existência, active, expires_at, max_uses, min_order_value)
        //       e salvar em $_SESSION['coupon'] = ['id' => ..., 'code' => ..., 'discount' => ...].
        Flash::add('warning', "TODO: Implementar CartController::applyCoupon() para validar o cupom '{$code}' no MySQL.");

        return View::redirect($response, str_starts_with($redirectTo, '/') ? $redirectTo : '/carrinho');
    }

    /**
     * POST /carrinho/cupom/remover
     */
    public function removeCoupon(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $data = (array) ($request->getParsedBody() ?? []);
        $redirectTo = (string) ($data['redirect_to'] ?? '/carrinho');

        Session::remove('coupon');
        Flash::add('info', 'Cupom removido do carrinho.');

        return View::redirect($response, str_starts_with($redirectTo, '/') ? $redirectTo : '/carrinho');
    }
}
