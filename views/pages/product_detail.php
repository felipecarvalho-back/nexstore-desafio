<nav class="breadcrumb" aria-label="Breadcrumb">
    <a href="/" class="back-pill">
        <span class="material-symbols-outlined" style="font-size:18px" aria-hidden="true">arrow_back</span>
        <span>Voltar para a Vitrine</span>
    </a>
    <span aria-hidden="true">/</span>
    <span id="detailCategoryCrumb">Catálogo</span>
    <span aria-hidden="true">/</span>
    <span id="detailBreadcrumb" class="mono">Produto</span>
</nav>

<section id="productDetailContainer" class="card">
    <div class="empty-state">
        <strong>Carregando produto...</strong>
        <p>Buscando informações em <code>GET /api/products/{id}</code>.</p>
    </div>
</section>

<section id="relatedSection" class="card hidden">
    <div class="card-header">
        <div>
            <h2>Produtos relacionados</h2>
            <p class="muted">Outros itens recomendados para o seu setup.</p>
        </div>
    </div>
    <div id="relatedGrid" class="product-grid"></div>
</section>
