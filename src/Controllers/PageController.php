<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Controller das páginas HTML do mini e-commerce (JÁ IMPLEMENTADO).
 * Cada página carrega seus dados via API Real (/api/*) ou Preview (localStorage).
 */
final class PageController
{
    public function home(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return View::render($response, 'home', [
            'pageTitle' => 'Vitrine — NexStore',
            'activeNav' => 'home',
            'pageKey' => 'home',
        ]);
    }

    /**
     * @param array<string, string> $args
     */
    public function productDetail(
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $args = []
    ): ResponseInterface {
        $productId = (int) ($args['id'] ?? 0);

        return View::render($response, 'product_detail', [
            'pageTitle' => 'Detalhes do Produto — NexStore',
            'activeNav' => 'home',
            'pageKey' => 'product-detail',
            'productId' => $productId,
        ]);
    }

    public function cart(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return View::render($response, 'cart', [
            'pageTitle' => 'Carrinho — NexStore',
            'activeNav' => 'cart',
            'pageKey' => 'cart',
        ]);
    }

    public function checkout(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return View::render($response, 'checkout', [
            'pageTitle' => 'Checkout — NexStore',
            'activeNav' => 'cart',
            'pageKey' => 'checkout',
        ]);
    }

    public function orders(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return View::render($response, 'orders', [
            'pageTitle' => 'Meus Pedidos — NexStore',
            'activeNav' => 'orders',
            'pageKey' => 'orders',
        ]);
    }

    /**
     * @param array<string, string> $args
     */
    public function orderDetail(
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $args = []
    ): ResponseInterface {
        $orderId = (int) ($args['id'] ?? 0);

        return View::render($response, 'order_detail', [
            'pageTitle' => "Pedido #{$orderId} — NexStore",
            'activeNav' => 'orders',
            'pageKey' => 'order-detail',
            'orderId' => $orderId,
        ]);
    }

    public function adminProducts(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return View::render($response, 'admin_products', [
            'pageTitle' => 'Gestão de Produtos & Estoque — NexStore',
            'activeNav' => 'admin-products',
            'pageKey' => 'admin-products',
        ]);
    }

    public function adminCoupons(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return View::render($response, 'admin_coupons', [
            'pageTitle' => 'Cupons de Desconto — NexStore',
            'activeNav' => 'admin-coupons',
            'pageKey' => 'admin-coupons',
        ]);
    }
}
