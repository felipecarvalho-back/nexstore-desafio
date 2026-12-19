<?php

declare(strict_types=1);

use App\Controllers\CouponController;
use App\Controllers\HealthController;
use App\Controllers\OrderController;
use App\Controllers\ProductController;
use App\Core\Router;

return static function (Router $router): void {
    // Referência implementada (health check + status do MySQL)
    $router->get('/api/health', [HealthController::class, 'show']);

    // Produtos e estoque (stubs do desafio)
    $router->get('/api/products', [ProductController::class, 'index']);
    $router->post('/api/products', [ProductController::class, 'store']);
    $router->patch('/api/products/{id}/stock', [ProductController::class, 'adjustStock']);

    // Cupons (stubs do desafio)
    $router->get('/api/coupons', [CouponController::class, 'index']);
    $router->post('/api/coupons/validate', [CouponController::class, 'validate']);

    // Pedidos (stubs do desafio)
    $router->get('/api/orders', [OrderController::class, 'index']);
    $router->post('/api/orders', [OrderController::class, 'store']);
    $router->post('/api/orders/{id}/cancel', [OrderController::class, 'cancel']);
};
