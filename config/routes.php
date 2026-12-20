<?php

declare(strict_types=1);

use App\Controllers\CouponController;
use App\Controllers\HealthController;
use App\Controllers\OrderController;
use App\Controllers\PageController;
use App\Controllers\ProductController;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

return static function (App $app): void {
    // -------------------------------------------------------------------------
    // Páginas Web do Mini E-commerce (Storefront + Backoffice)
    // -------------------------------------------------------------------------
    $app->get('/', [PageController::class, 'home']);
    $app->get('/produtos/{id:\d+}', [PageController::class, 'productDetail']);
    $app->get('/carrinho', [PageController::class, 'cart']);
    $app->get('/checkout', [PageController::class, 'checkout']);
    $app->get('/pedidos', [PageController::class, 'orders']);
    $app->get('/pedidos/{id:\d+}', [PageController::class, 'orderDetail']);

    $app->group('/admin', static function (RouteCollectorProxy $admin): void {
        $admin->get('/produtos', [PageController::class, 'adminProducts']);
        $admin->get('/cupons', [PageController::class, 'adminCoupons']);
    });

    // -------------------------------------------------------------------------
    // API REST (/api/*)
    // -------------------------------------------------------------------------
    $app->group('/api', static function (RouteCollectorProxy $api): void {
        // Referência implementada (health check + status do MySQL)
        $api->get('/health', [HealthController::class, 'show']);

        // Produtos e estoque (stubs do desafio)
        $api->get('/products', [ProductController::class, 'index']);
        $api->get('/products/{id:\d+}', [ProductController::class, 'show']);
        $api->post('/products', [ProductController::class, 'store']);
        $api->patch('/products/{id:\d+}/stock', [ProductController::class, 'adjustStock']);

        // Cupons (stubs do desafio)
        $api->get('/coupons', [CouponController::class, 'index']);
        $api->post('/coupons/validate', [CouponController::class, 'validate']);

        // Pedidos (stubs do desafio)
        $api->get('/orders', [OrderController::class, 'index']);
        $api->get('/orders/{id:\d+}', [OrderController::class, 'show']);
        $api->post('/orders', [OrderController::class, 'store']);
        $api->post('/orders/{id:\d+}/cancel', [OrderController::class, 'cancel']);
    });
};
