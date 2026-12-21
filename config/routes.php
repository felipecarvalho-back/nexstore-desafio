<?php

declare(strict_types=1);

use App\Controllers\Admin\AdminController;
use App\Controllers\Api\CatalogApiController;
use App\Controllers\Api\CouponApiController;
use App\Controllers\Api\HealthController;
use App\Controllers\Api\StockApiController;
use App\Controllers\AuthController;
use App\Controllers\CartController;
use App\Controllers\OrderController;
use App\Controllers\StoreController;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

return static function (App $app): void {
    // -------------------------------------------------------------------------
    // Loja (MVC Server-Side Rendering)
    // -------------------------------------------------------------------------
    $app->get('/', [StoreController::class, 'home']);
    $app->get('/produtos/{id:\d+}', [StoreController::class, 'productDetail']);

    // Carrinho em $_SESSION (Post/Redirect/Get)
    $app->get('/carrinho', [CartController::class, 'index']);
    $app->post('/carrinho/adicionar', [CartController::class, 'add']);
    $app->post('/carrinho/atualizar', [CartController::class, 'update']);
    $app->post('/carrinho/remover', [CartController::class, 'remove']);
    $app->post('/carrinho/limpar', [CartController::class, 'clear']);
    $app->post('/carrinho/cupom', [CartController::class, 'applyCoupon']);
    $app->post('/carrinho/cupom/remover', [CartController::class, 'removeCoupon']);

    // Checkout & Pedidos do Cliente
    $app->get('/checkout', [OrderController::class, 'checkoutPage']);
    $app->post('/checkout', [OrderController::class, 'store']);
    $app->get('/pedidos', [OrderController::class, 'index']);
    $app->get('/pedidos/{id:\d+}', [OrderController::class, 'show']);
    $app->post('/pedidos/{id:\d+}/cancelar', [OrderController::class, 'cancel']);

    // -------------------------------------------------------------------------
    // Autenticação Unificada (Login e Cadastro — o backend direciona admin/cliente)
    // -------------------------------------------------------------------------
    $app->get('/login', [AuthController::class, 'showLogin']);
    $app->post('/login', [AuthController::class, 'login']);
    $app->get('/cadastro', [AuthController::class, 'showRegister']);
    $app->post('/cadastro', [AuthController::class, 'register']);
    $app->post('/logout', [AuthController::class, 'logout']);

    // -------------------------------------------------------------------------
    // Painel Administrativo (/admin/* — Layout Backoffice dedicado)
    // -------------------------------------------------------------------------
    $app->group('/admin', static function (RouteCollectorProxy $admin): void {
        $admin->get('', [AdminController::class, 'dashboard']);
        $admin->get('/', [AdminController::class, 'dashboard']);
        $admin->get('/produtos', [AdminController::class, 'products']);
        $admin->post('/produtos', [AdminController::class, 'storeProduct']);
        $admin->post('/produtos/{id:\d+}/estoque', [AdminController::class, 'adjustStock']);
        $admin->get('/pedidos', [AdminController::class, 'orders']);
        $admin->get('/cupons', [AdminController::class, 'coupons']);
        $admin->post('/cupons', [AdminController::class, 'storeCoupon']);
    });

    // -------------------------------------------------------------------------
    // API JSON para interações em tempo real (/api/*)
    // -------------------------------------------------------------------------
    $app->group('/api', static function (RouteCollectorProxy $api): void {
        $api->get('/health', [HealthController::class, 'show']);
        $api->get('/products/search', [CatalogApiController::class, 'search']);
        $api->post('/coupons/validate', [CouponApiController::class, 'validate']);
        $api->patch('/products/{id:\d+}/stock', [StockApiController::class, 'adjust']);
    });
};
