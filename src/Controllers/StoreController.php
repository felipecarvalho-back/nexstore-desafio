<?php

declare(strict_types=1);

namespace Src\Controllers;

use Src\Core\View;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Src\Repositories\ProdutoRepository;

/**
 * Controller MVC da Vitrine e Detalhes de Produto.
 *
 * @todo Conectar ao MySQL via Repository/Service (Database::getConnection())
 *       para buscar os produtos reais e categorias ativas.
 */
final class StoreController
{
    /**
     * GET /
     * Query params suportados no MVC: ?search=...&category=...&in_stock=1&sort=newest|price_asc|price_desc|name_asc
     */
    public function home(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $query = $request->getQueryParams();

        $filters = [
            'search' => trim((string) ($query['search'] ?? '')),
            'category' => trim((string) ($query['category'] ?? '')),
            'in_stock' => ($query['in_stock'] ?? '') === '1',
            'sort' => (string) ($query['sort'] ?? 'newest'),
        ];
        $produtoRepository = new ProdutoRepository();
        $products = $produtoRepository->buscarPorFiltros($filters);
        $categories = ['Periféricos', 'Monitores', 'Hardware', 'Mobiliário', 'Áudio'];

        return View::render($response, 'store/home', [
            'pageTitle' => 'Vitrine — NexStore',
            'activeNav' => 'home',
            'products' => $products,
            'categories' => $categories,
            'filters' => $filters,
            'todoHint' => 'Implemente StoreController::home() para buscar os produtos ativos no MySQL com filtros (search, category, in_stock, sort) e passar $products para View::render().',
        ]);
    }

    /**
     * GET /produtos/{id}
     *
     * @param array<string, string> $args
     */
    public function productDetail(
        ServerRequestInterface $request,
        ResponseInterface $response,
        array $args = []
    ): ResponseInterface {
        $productId = (int) ($args['id'] ?? 0);

        // @todo Buscar o produto pelo $productId no MySQL + até 4 produtos relacionados da mesma categoria
        $product = null;
        $related = [];

        return View::render($response, 'store/product_detail', [
            'pageTitle' => "Produto #{$productId} — NexStore",
            'activeNav' => 'home',
            'productId' => $productId,
            'product' => $product,
            'related' => $related,
            'todoHint' => "Implemente StoreController::productDetail() para consultar o produto #{$productId} e produtos relacionados no MySQL (retornando status 404 caso não exista).",
        ]);
    }
}
