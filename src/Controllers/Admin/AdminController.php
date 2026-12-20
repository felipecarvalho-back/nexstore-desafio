<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Flash;
use App\Core\View;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Controller MVC do Painel Administrativo (/admin/*).
 * Renderiza todas as páginas no layout dedicado views/layouts/admin.php.
 */
final class AdminController
{
    /**
     * GET /admin
     */
    public function dashboard(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        // @todo Buscar métricas reais do MySQL (orders, products e últimas movimentações de stock_movements)
        $stats = [
            'confirmed_revenue' => 0.0,
            'confirmed_orders' => 0,
            'active_products' => 0,
            'low_stock_count' => 0,
        ];
        $recentOrders = [];
        $recentMovements = [];

        return View::render($response, 'admin/dashboard', [
            'pageTitle' => 'Dashboard Admin — NexStore',
            'adminNav' => 'dashboard',
            'sectionTitle' => 'Visão Geral',
            'sectionSubtitle' => 'Resumo operacional de faturamento, pedidos e movimentações de estoque.',
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'recentMovements' => $recentMovements,
            'todoHint' => 'Implemente AdminController::dashboard() para alimentar os KPIs, últimos pedidos e histórico de stock_movements a partir do MySQL.',
        ], 'admin');
    }

    /**
     * GET /admin/produtos
     */
    public function products(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        // @todo Listar todos os produtos (incluindo inativos) e calcular contadores de estoque
        $products = [];
        $stats = [
            'total_count' => 0,
            'active_count' => 0,
            'low_stock_count' => 0,
            'out_of_stock_count' => 0,
        ];

        return View::render($response, 'admin/products', [
            'pageTitle' => 'Produtos & Estoque — NexStore Admin',
            'adminNav' => 'products',
            'sectionTitle' => 'Produtos & Estoque',
            'sectionSubtitle' => 'Cadastro de SKUs, auditoria de itens inativos e ajuste transacional de estoque.',
            'products' => $products,
            'stats' => $stats,
            'todoHint' => 'Implemente AdminController::products(), storeProduct() e adjustStock() usando transações PDO e gravando auditoria em stock_movements.',
        ], 'admin');
    }

    /**
     * POST /admin/produtos
     */
    public function storeProduct(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        // @todo Validar SKU único, price > 0, stock >= 0, inserir em products e registrar entrada inicial em stock_movements
        Flash::add('warning', 'TODO: Implementar AdminController::storeProduct() para cadastrar produto e registrar estoque inicial.');
        return View::redirect($response, '/admin/produtos');
    }

    /**
     * POST /admin/produtos/{id}/estoque
     *
     * @param array<string, string> $args
     */
    public function adjustStock(
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $args = []
    ): ResponseInterface {
        $id = (int) ($args['id'] ?? 0);

        // @todo Executar em transação PDO com SELECT ... FOR UPDATE, impedir estoque negativo e gravar em stock_movements
        Flash::add('warning', "TODO: Implementar AdminController::adjustStock() para movimentar o estoque do produto #{$id} com SELECT ... FOR UPDATE.");
        return View::redirect($response, '/admin/produtos');
    }

    /**
     * GET /admin/pedidos
     */
    public function orders(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $statusFilter = trim((string) ($request->getQueryParams()['status'] ?? ''));

        // @todo Listar todos os pedidos da loja com filtro opcional de status e resumo financeiro
        $orders = [];
        $summary = [
            'confirmed_revenue' => 0.0,
            'confirmed_count' => 0,
            'cancelled_count' => 0,
        ];

        return View::render($response, 'admin/orders', [
            'pageTitle' => 'Gestão de Pedidos — NexStore Admin',
            'adminNav' => 'orders',
            'sectionTitle' => 'Pedidos da Loja',
            'sectionSubtitle' => 'Acompanhamento de vendas confirmadas e cancelamentos com estorno de estoque.',
            'statusFilter' => $statusFilter,
            'orders' => $orders,
            'summary' => $summary,
            'todoHint' => 'Implemente AdminController::orders() (reaproveitando seu OrderService/OrderRepository) para listar os pedidos no painel.',
        ], 'admin');
    }

    /**
     * GET /admin/cupons
     */
    public function coupons(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        // @todo Listar todos os cupons cadastrados na tabela coupons
        $coupons = [];

        return View::render($response, 'admin/coupons', [
            'pageTitle' => 'Cupons de Desconto — NexStore Admin',
            'adminNav' => 'coupons',
            'sectionTitle' => 'Cupons de Desconto',
            'sectionSubtitle' => 'Regras promocionais por percentual ou valor fixo, limites de uso e validade.',
            'coupons' => $coupons,
            'todoHint' => 'Implemente AdminController::coupons() para listar os cupons do MySQL e storeCoupon() como diferencial.',
        ], 'admin');
    }

    /**
     * POST /admin/cupons
     */
    public function storeCoupon(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        Flash::add('warning', 'TODO: Implementar AdminController::storeCoupon() para criar novos cupons promocionais no MySQL.');
        return View::redirect($response, '/admin/cupons');
    }
}
