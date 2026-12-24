<?php

declare(strict_types=1);

namespace Src\Repositories;

use PDO;
use Src\Core\Database;

class ProdutoRepository
{
    public function buscarPorFiltros(array $filters = []): array
    {
        $db = Database::getConnection();

        $conditions = ['active = 1'];
        $params = [];

        if (!empty($filters['search'])) {
            $conditions[] = '(name LIKE :search_name OR sku LIKE :search_sku)';
            $termo = '%' . $filters['search'] . '%';
            $params['search_name'] = $termo;
            $params['search_sku'] = $termo;
        }

        if (!empty($filters['category'])) {
            $conditions[] = 'category = :category';
            $params['category'] = $filters['category'];
        }

        if (!empty($filters['in_stock'])) {
            $conditions[] = 'stock > 0';
        }

        $orderBy = match ($filters['sort'] ?? 'newest') {
            'price_asc'  => 'price ASC',
            'price_desc' => 'price DESC',
            'name_asc'   => 'name ASC',
            default      => 'created_at DESC, id DESC',
        };

        $whereSql = implode(' AND ', $conditions);
        $sql = "SELECT * FROM products WHERE {$whereSql} ORDER BY {$orderBy}";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
