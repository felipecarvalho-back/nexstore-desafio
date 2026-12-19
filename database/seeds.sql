-- =============================================================================
-- NexStore - Desafio Técnico PHP Pleno
-- Seeds iniciais para desenvolvimento e testes de regras de negócio
-- =============================================================================

INSERT IGNORE INTO products (id, sku, name, category, price, stock, active) VALUES
    (1, 'PER-001', 'Teclado Mecânico RGB Switch Brown', 'Periféricos', 349.90, 14, 1),
    (2, 'PER-002', 'Mouse Wireless Ergonômico 16000 DPI', 'Periféricos', 229.90, 22, 1),
    (3, 'MON-001', 'Monitor IPS 27" QHD 165Hz', 'Monitores', 1699.00, 2, 1),
    (4, 'AUD-001', 'Headset Studio Cancelamento de Ruído', 'Áudio', 489.00, 8, 1),
    (5, 'HW-001', 'SSD NVMe Gen4 1TB M.2', 'Hardware', 429.90, 0, 1),
    (6, 'MOB-001', 'Cadeira Ergonômica Mesh Pro', 'Mobiliário', 1299.00, 5, 1),
    (7, 'PER-003', 'Webcam Full HD 60fps com Microfone', 'Periféricos', 279.00, 11, 1),
    (8, 'HW-002', 'Placa de Captura USB-C 4K (Descontinuada)', 'Hardware', 599.00, 3, 0);

INSERT IGNORE INTO coupons (id, code, type, value, min_order_value, max_uses, used_count, expires_at, active) VALUES
    (1, 'BEMVINDO10', 'percentage', 10.00, 100.00, NULL, 0, NULL, 1),
    (2, 'DESC50', 'fixed', 50.00, 250.00, 10, 1, '2027-12-31 23:59:59', 1),
    (3, 'ESGOTADO20', 'percentage', 20.00, 150.00, 3, 3, NULL, 1),
    (4, 'EXPIRADO15', 'percentage', 15.00, 50.00, NULL, 0, '2025-01-01 00:00:00', 1),
    (5, 'INATIVO25', 'percentage', 25.00, 0.00, NULL, 0, NULL, 0);

-- Pedido #1: Confirmado com cupom DESC50
INSERT IGNORE INTO orders (id, customer_name, customer_email, coupon_id, subtotal, discount, total, status, created_at, cancelled_at) VALUES
    (1, 'Ana Carolina Souza', 'ana.souza@example.com', 2, 579.80, 50.00, 529.80, 'confirmed', DATE_SUB(NOW(), INTERVAL 2 DAY), NULL),
    (2, 'Marcos Oliveira', 'marcos.oliveira@example.com', NULL, 489.00, 0.00, 489.00, 'cancelled', DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 18 HOUR));

INSERT IGNORE INTO order_items (id, order_id, product_id, quantity, unit_price, line_total) VALUES
    (1, 1, 1, 1, 349.90, 349.90),
    (2, 1, 2, 1, 229.90, 229.90),
    (3, 2, 4, 1, 489.00, 489.00);

INSERT IGNORE INTO stock_movements (id, product_id, order_id, type, quantity, reason, created_at) VALUES
    (1, 1, NULL, 'in', 15, 'Carga inicial de estoque', DATE_SUB(NOW(), INTERVAL 5 DAY)),
    (2, 2, NULL, 'in', 23, 'Carga inicial de estoque', DATE_SUB(NOW(), INTERVAL 5 DAY)),
    (3, 3, NULL, 'in', 2, 'Carga inicial de estoque', DATE_SUB(NOW(), INTERVAL 5 DAY)),
    (4, 4, NULL, 'in', 8, 'Carga inicial de estoque', DATE_SUB(NOW(), INTERVAL 5 DAY)),
    (5, 6, NULL, 'in', 5, 'Carga inicial de estoque', DATE_SUB(NOW(), INTERVAL 5 DAY)),
    (6, 7, NULL, 'in', 11, 'Carga inicial de estoque', DATE_SUB(NOW(), INTERVAL 5 DAY)),
    (7, 8, NULL, 'in', 3, 'Carga inicial de estoque', DATE_SUB(NOW(), INTERVAL 5 DAY)),
    (8, 1, 1, 'out', 1, 'Baixa automática do pedido #1', DATE_SUB(NOW(), INTERVAL 2 DAY)),
    (9, 2, 1, 'out', 1, 'Baixa automática do pedido #1', DATE_SUB(NOW(), INTERVAL 2 DAY)),
    (10, 4, 2, 'out', 1, 'Baixa automática do pedido #2', DATE_SUB(NOW(), INTERVAL 1 DAY)),
    (11, 4, 2, 'reversal', 1, 'Estorno por cancelamento do pedido #2', DATE_SUB(NOW(), INTERVAL 18 HOUR));
