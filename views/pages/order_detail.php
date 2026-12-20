<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/pedidos" class="back-pill">
        <span class="material-symbols-outlined" style="font-size:18px" aria-hidden="true">arrow_back</span>
        <span>Voltar para Pedidos</span>
    </a>
    <span aria-hidden="true">/</span>
    <span id="orderBreadcrumb" class="mono">Pedido</span>
</nav>

<div id="orderCreatedBanner" class="banner banner-success hidden">
    <div class="banner-body">
        <span class="material-symbols-outlined" style="font-size:22px" aria-hidden="true">check_circle</span>
        <strong>Pedido confirmado com sucesso!</strong>
        <span>Estoque atualizado e registro gravado em <code>stock_movements</code>.</span>
    </div>
    <a href="/" class="btn btn-sm btn-secondary">Voltar à Vitrine</a>
</div>

<section id="orderDetailContainer" class="card">
    <div class="empty-state">
        <strong>Carregando pedido...</strong>
        <p>Buscando dados em <code>GET /api/orders/{id}</code>.</p>
    </div>
</section>
