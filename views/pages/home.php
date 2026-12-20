<section class="hero" aria-label="Destaque promocional">
    <div class="hero-copy">
        <span class="promo-pill">
            <span class="material-symbols-outlined" aria-hidden="true">local_offer</span>
            <span>Cupom BEMVINDO10 • 10% OFF acima de R$ 100</span>
        </span>

        <h1>Hardware e periféricos para o seu melhor setup.</h1>

        <p>Teclados mecânicos, monitores ultrawide e estações Thunderbolt com estoque em tempo real e envio imediato.</p>

        <div class="hero-actions">
            <a href="#catalogo" class="btn btn-primary">Explorar catálogo</a>
            <button type="button" id="heroInStockBtn" class="btn btn-secondary">Ver itens em estoque</button>
        </div>
    </div>

    <div>
        <div class="hero-media-frame">
            <img src="/assets/images/hero_desk_setup.jpg" alt="Setup minimalista com teclado mecânico, monitor ultrawide e luminária de mesa">
        </div>
        <div class="hero-trust-bar">
            <div class="hero-trust-left">
                <span class="material-symbols-outlined" aria-hidden="true">verified</span>
                <span>Garantia oficial e nota fiscal</span>
            </div>
            <span class="hero-sku-count" id="heroSkuCount">8 SKUs ativos</span>
        </div>
    </div>
</section>

<section id="catalogo" class="card filter-panel" aria-label="Filtros do catálogo">
    <div class="filter-top-row">
        <form id="homeSearchForm" class="searchbar-pill" role="search">
            <span class="material-symbols-outlined" aria-hidden="true">search</span>
            <input type="search" id="homeSearch" placeholder="Buscar por nome ou SKU (ex: PER-001)..." aria-label="Buscar produtos por nome ou SKU">
            <button type="submit" class="searchbar-submit" aria-label="Buscar">
                <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
            </button>
        </form>

        <div class="filter-controls-right">
            <select id="homeSort" class="input input-pill" aria-label="Ordenar produtos">
                <option value="newest">Mais recentes</option>
                <option value="price_asc">Menor preço</option>
                <option value="price_desc">Maior preço</option>
                <option value="name_asc">Nome (A–Z)</option>
            </select>

            <label class="chip-check">
                <input type="checkbox" id="homeInStockOnly">
                <span class="material-symbols-outlined" aria-hidden="true">check_circle</span>
                <span>Apenas em estoque</span>
            </label>

            <button type="button" id="homeReload" class="btn btn-ghost btn-sm" title="Recarregar catálogo">
                <span class="material-symbols-outlined" aria-hidden="true">refresh</span>
                <span>Atualizar</span>
            </button>
        </div>
    </div>

    <div class="filter-bottom-row">
        <div id="homeCategoryChips" class="chips-row" role="group" aria-label="Filtrar por categoria">
            <button type="button" class="chip active" data-category="">Todas</button>
        </div>
        <span id="resultsCount" class="results-count">0 produtos</span>
    </div>
</section>

<section aria-label="Produtos em destaque">
    <div id="catalogGrid" class="product-grid"></div>
</section>
