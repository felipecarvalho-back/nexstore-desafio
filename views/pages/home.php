<section aria-label="Destaque promocional" class="grid grid-cols-1 lg:grid-cols-12 items-center gap-gutter-xl rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl shadow-sm">
    <div class="lg:col-span-6 flex flex-col items-start gap-gutter-lg">
        <span class="inline-flex items-center gap-1.5 rounded-full bg-light-surface-container-low px-3.5 py-1 text-light-secondary">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">local_offer</span>
            <span class="font-label text-label-sm">Cupom BEMVINDO10 • 10% OFF acima de R$ 100</span>
        </span>

        <h1 class="font-headline text-3xl sm:text-display-lg text-light-on-surface text-balance">
            Hardware e periféricos para o seu melhor setup.
        </h1>

        <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose">
            Teclados mecânicos, monitores ultrawide e estações Thunderbolt com estoque em tempo real e envio imediato.
        </p>

        <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
            <a href="#catalogo" class="inline-flex items-center justify-center gap-2 rounded-full bg-light-primary px-6 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container">
                <span>Explorar catálogo</span>
            </a>

            <button type="button" id="heroInStockBtn" class="inline-flex items-center justify-center gap-2 rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-5 py-2.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">
                <span>Ver itens em estoque</span>
            </button>
        </div>
    </div>

    <div class="lg:col-span-6">
        <div class="overflow-hidden rounded-lg border border-light-outline-variant bg-light-surface-container-low">
            <img src="/assets/images/hero_desk_setup.jpg" alt="Setup minimalista com teclado mecânico, monitor ultrawide e luminária de mesa" class="h-72 w-full object-cover">
        </div>
        <div class="mt-gutter-md flex flex-wrap items-center justify-between gap-gutter-md rounded-md bg-light-surface-container-low px-gutter-lg py-gutter-md">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px] text-light-primary" aria-hidden="true">verified</span>
                <span class="font-body text-body-md text-light-on-surface">Garantia oficial e nota fiscal</span>
            </div>
            <span id="heroSkuCount" class="font-mono text-mono-md text-light-primary tabular-nums">8 SKUs ativos</span>
        </div>
    </div>
</section>

<section id="catalogo" aria-label="Filtros do catálogo" class="flex flex-col gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg shadow-sm">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md">
        <form id="homeSearchForm" role="search" class="flex w-full max-w-md items-center gap-2 rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-1 focus-within:border-light-primary focus-within:ring-2 focus-within:ring-light-primary/20">
            <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant" aria-hidden="true">search</span>
            <input type="search" id="homeSearch" placeholder="Buscar por nome ou SKU (ex: PER-001)..." aria-label="Buscar produtos por nome ou SKU" class="w-full border-0 bg-transparent p-1 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:ring-0">
            <button type="submit" aria-label="Buscar" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-light-primary text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
            </button>
        </form>

        <div class="flex flex-wrap items-center gap-2.5">
            <select id="homeSort" aria-label="Ordenar produtos" class="rounded-full border border-light-outline-variant bg-light-surface-container-lowest py-1.5 pl-4 pr-9 font-label text-label-lg text-light-on-surface focus:border-light-primary focus:ring-light-primary/20">
                <option value="newest">Mais recentes</option>
                <option value="price_asc">Menor preço</option>
                <option value="price_desc">Maior preço</option>
                <option value="name_asc">Nome (A–Z)</option>
            </select>

            <label class="inline-flex cursor-pointer select-none items-center gap-2 rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-1.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">
                <input type="checkbox" id="homeInStockOnly" class="h-4 w-4 rounded border-light-outline-variant text-light-primary focus:ring-light-primary/20">
                <span class="material-symbols-outlined text-[16px] text-success" aria-hidden="true">check_circle</span>
                <span>Apenas em estoque</span>
            </label>

            <button type="button" id="homeReload" class="inline-flex items-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-1.5 font-label text-label-sm text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low hover:text-light-on-surface" title="Recarregar catálogo">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">refresh</span>
                <span>Atualizar</span>
            </button>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-gutter-md border-t border-light-outline-variant pt-gutter-md">
        <div id="homeCategoryChips" class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filtrar por categoria">
            <button type="button" class="inline-flex items-center gap-1.5 rounded-full border border-light-primary bg-light-primary px-4 py-1.5 font-label text-label-lg text-light-on-primary" data-category="">Todas</button>
        </div>
        <span id="resultsCount" class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">0 produtos</span>
    </div>
</section>

<section aria-label="Produtos em destaque">
    <div id="catalogGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch"></div>
</section>
