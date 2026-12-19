<?php
/** @var string $appName */
/** @var int $lowStockThreshold */
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body data-low-stock-threshold="<?= (int) $lowStockThreshold ?>">
    <div class="app-shell">
        <header class="topbar">
            <div class="brand">
                <div class="brand-mark" aria-hidden="true">N</div>
                <div>
                    <h1 class="brand-title">NexStore</h1>
                    <p class="brand-subtitle">Desafio Técnico PHP Pleno · Pedidos, Cupons &amp; Estoque</p>
                </div>
            </div>

            <div class="topbar-actions">
                <button type="button" id="healthBadge" class="status-pill status-loading" title="Clique para verificar saúde da API e do MySQL">
                    <span class="dot"></span>
                    <span id="healthBadgeText">Verificando API...</span>
                </button>

                <div class="mode-switch" role="group" aria-label="Fonte de dados">
                    <button type="button" class="mode-btn active" data-mode="api">API Real</button>
                    <button type="button" class="mode-btn" data-mode="mock">Preview Visual</button>
                </div>
            </div>
        </header>

        <section id="envBanner" class="banner banner-info hidden" role="status">
            <div class="banner-body">
                <strong id="envBannerTitle">Aviso</strong>
                <span id="envBannerMessage"></span>
            </div>
            <button type="button" id="envBannerAction" class="btn btn-sm btn-ghost hidden">Ativar Preview Visual</button>
        </section>

        <section class="http-bar" aria-label="Inspector da última chamada HTTP">
            <div class="http-bar-left">
                <span class="http-label">Última chamada</span>
                <span id="httpMethod" class="http-method">—</span>
                <code id="httpUrl" class="http-url">Aguardando requisição...</code>
            </div>
            <div class="http-bar-right">
                <span id="httpStatus" class="http-status">—</span>
                <span id="httpTime" class="http-time">0 ms</span>
            </div>
        </section>

        <section class="kpi-grid" aria-label="Indicadores">
            <article class="kpi-card">
                <span class="kpi-label">Faturamento Confirmado</span>
                <strong class="kpi-value" id="kpiRevenue">R$ 0,00</strong>
                <span class="kpi-foot">Pedidos com status <code>confirmed</code></span>
            </article>
            <article class="kpi-card">
                <span class="kpi-label">Pedidos Confirmados</span>
                <strong class="kpi-value" id="kpiOrders">0</strong>
                <span class="kpi-foot" id="kpiOrdersFoot">0 cancelado(s)</span>
            </article>
            <article class="kpi-card">
                <span class="kpi-label">Produtos Ativos</span>
                <strong class="kpi-value" id="kpiProducts">0</strong>
                <span class="kpi-foot" id="kpiProductsFoot">Catálogo disponível</span>
            </article>
            <article class="kpi-card">
                <span class="kpi-label">Alerta de Estoque Baixo</span>
                <strong class="kpi-value kpi-warn" id="kpiLowStock">0</strong>
                <span class="kpi-foot">Ativos com estoque ≤ <?= (int) $lowStockThreshold ?> un.</span>
            </article>
        </section>

        <nav class="tabs" role="tablist" aria-label="Seções">
            <button type="button" class="tab active" role="tab" aria-selected="true" data-tab="pos">Novo Pedido (PDV)</button>
            <button type="button" class="tab" role="tab" aria-selected="false" data-tab="products">Produtos &amp; Estoque</button>
            <button type="button" class="tab" role="tab" aria-selected="false" data-tab="orders">Pedidos Realizados</button>
            <button type="button" class="tab" role="tab" aria-selected="false" data-tab="coupons">Cupons de Teste</button>
        </nav>

        <main>
            <!-- ABA 1: PDV / CHECKOUT -->
            <section id="tab-pos" class="tab-panel active">
                <div class="pos-layout">
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h2>Catálogo de Produtos</h2>
                                <p class="muted">Consome <code>GET /api/products</code> com filtros combinados.</p>
                            </div>
                        </div>

                        <div class="toolbar">
                            <input type="search" id="posSearch" class="input" placeholder="Buscar por nome ou SKU...">
                            <select id="posCategory" class="input">
                                <option value="">Todas as categorias</option>
                            </select>
                            <label class="checkbox-pill">
                                <input type="checkbox" id="posInStockOnly">
                                <span>Apenas com estoque</span>
                            </label>
                            <button type="button" id="posReload" class="btn btn-ghost btn-sm">Atualizar</button>
                        </div>

                        <div id="catalogGrid" class="product-grid"></div>
                    </div>

                    <aside class="card cart-card">
                        <div class="card-header">
                            <div>
                                <h2>Carrinho &amp; Checkout</h2>
                                <p class="muted">Valida cupom e finaliza via transação PDO.</p>
                            </div>
                            <button type="button" id="clearCartBtn" class="btn btn-ghost btn-sm">Limpar</button>
                        </div>

                        <div id="cartItems" class="cart-items"></div>

                        <div class="coupon-box">
                            <label for="couponInput" class="field-label">Cupom de desconto</label>
                            <div class="coupon-row">
                                <input type="text" id="couponInput" class="input uppercase" placeholder="Ex.: BEMVINDO10">
                                <button type="button" id="applyCouponBtn" class="btn btn-secondary">Aplicar</button>
                            </div>
                            <div id="couponFeedback" class="coupon-feedback hidden"></div>
                        </div>

                        <dl class="totals">
                            <div>
                                <dt>Subtotal</dt>
                                <dd id="summarySubtotal">R$ 0,00</dd>
                            </div>
                            <div class="discount-row">
                                <dt>Desconto</dt>
                                <dd id="summaryDiscount">- R$ 0,00</dd>
                            </div>
                            <div class="grand-total">
                                <dt>Total</dt>
                                <dd id="summaryTotal">R$ 0,00</dd>
                            </div>
                        </dl>

                        <form id="checkoutForm" class="stack">
                            <div>
                                <label for="customerName" class="field-label">Nome do cliente</label>
                                <input type="text" id="customerName" class="input" placeholder="Ex.: Mariana Ferreira" required>
                            </div>
                            <div>
                                <label for="customerEmail" class="field-label">E-mail</label>
                                <input type="email" id="customerEmail" class="input" placeholder="mariana@empresa.com" required>
                            </div>
                            <button type="submit" id="checkoutBtn" class="btn btn-primary btn-block">
                                Finalizar Pedido (POST /api/orders)
                            </button>
                        </form>
                    </aside>
                </div>
            </section>

            <!-- ABA 2: PRODUTOS & ESTOQUE -->
            <section id="tab-products" class="tab-panel">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h2>Gestão de Produtos &amp; Estoque</h2>
                            <p class="muted">Consome <code>GET /api/products?include_inactive=1</code>, <code>POST /api/products</code> e <code>PATCH /api/products/{id}/stock</code>.</p>
                        </div>
                        <button type="button" id="openNewProductBtn" class="btn btn-primary">+ Novo Produto</button>
                    </div>

                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>SKU</th>
                                    <th>Produto</th>
                                    <th>Categoria</th>
                                    <th class="right">Preço</th>
                                    <th class="center">Estoque</th>
                                    <th class="center">Status</th>
                                    <th class="right">Ações</th>
                                </tr>
                            </thead>
                            <tbody id="productsTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ABA 3: PEDIDOS -->
            <section id="tab-orders" class="tab-panel">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h2>Pedidos Realizados</h2>
                            <p class="muted">Consome <code>GET /api/orders</code> e <code>POST /api/orders/{id}/cancel</code>.</p>
                        </div>
                        <div class="filter-pills" id="orderStatusFilter">
                            <button type="button" class="pill active" data-status="">Todos</button>
                            <button type="button" class="pill" data-status="confirmed">Confirmados</button>
                            <button type="button" class="pill" data-status="cancelled">Cancelados</button>
                        </div>
                    </div>

                    <div id="ordersList" class="orders-list"></div>
                </div>
            </section>

            <!-- ABA 4: CUPONS -->
            <section id="tab-coupons" class="tab-panel">
                <div class="card">
                    <div class="card-header">
                        <div>
                            <h2>Cupons de Desconto (Cenários de Teste)</h2>
                            <p class="muted">Consome <code>GET /api/coupons</code>. Clique em copiar para testar a validação no checkout.</p>
                        </div>
                        <button type="button" id="couponsReload" class="btn btn-ghost btn-sm">Atualizar</button>
                    </div>

                    <div id="couponsGrid" class="coupon-grid"></div>
                </div>
            </section>
        </main>
    </div>

    <!-- MODAL: NOVO PRODUTO -->
    <div id="productModal" class="modal hidden" role="dialog" aria-modal="true" aria-labelledby="productModalTitle">
        <div class="modal-backdrop" data-close-modal="productModal"></div>
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 id="productModalTitle">Novo Produto</h3>
                <button type="button" class="icon-close" data-close-modal="productModal" aria-label="Fechar">×</button>
            </div>
            <form id="newProductForm" class="stack">
                <div class="form-row">
                    <div>
                        <label class="field-label" for="prodSku">SKU</label>
                        <input id="prodSku" class="input uppercase" type="text" placeholder="PER-010" required>
                    </div>
                    <div>
                        <label class="field-label" for="prodCategory">Categoria</label>
                        <input id="prodCategory" class="input" type="text" placeholder="Periféricos" required>
                    </div>
                </div>
                <div>
                    <label class="field-label" for="prodName">Nome do produto</label>
                    <input id="prodName" class="input" type="text" placeholder="Mousepad Speed XL" required>
                </div>
                <div class="form-row">
                    <div>
                        <label class="field-label" for="prodPrice">Preço (R$)</label>
                        <input id="prodPrice" class="input" type="number" step="0.01" min="0.01" placeholder="89.90" required>
                    </div>
                    <div>
                        <label class="field-label" for="prodStock">Estoque inicial</label>
                        <input id="prodStock" class="input" type="number" step="1" min="0" value="10" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-ghost" data-close-modal="productModal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar Produto</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: AJUSTAR ESTOQUE -->
    <div id="stockModal" class="modal hidden" role="dialog" aria-modal="true" aria-labelledby="stockModalTitle">
        <div class="modal-backdrop" data-close-modal="stockModal"></div>
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 id="stockModalTitle">Ajustar Estoque</h3>
                <button type="button" class="icon-close" data-close-modal="stockModal" aria-label="Fechar">×</button>
            </div>
            <p class="muted" id="stockProductLabel"></p>
            <form id="stockForm" class="stack">
                <input type="hidden" id="stockProductId">
                <div class="form-row">
                    <div>
                        <label class="field-label" for="stockType">Tipo de movimentação</label>
                        <select id="stockType" class="input">
                            <option value="in">Entrada (+)</option>
                            <option value="out">Saída (-)</option>
                        </select>
                    </div>
                    <div>
                        <label class="field-label" for="stockQuantity">Quantidade</label>
                        <input id="stockQuantity" class="input" type="number" step="1" min="1" value="1" required>
                    </div>
                </div>
                <div>
                    <label class="field-label" for="stockReason">Motivo (auditoria em stock_movements)</label>
                    <input id="stockReason" class="input" type="text" placeholder="Ex.: Reposição de fornecedor / Avaria" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-ghost" data-close-modal="stockModal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Confirmar Ajuste</button>
                </div>
            </form>
        </div>
    </div>

    <div id="toastContainer" class="toast-container" aria-live="polite"></div>
    <script src="/assets/js/app.js"></script>
</body>
</html>
