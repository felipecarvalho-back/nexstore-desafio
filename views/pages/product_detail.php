<nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2">
    <a href="/" class="inline-flex items-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-1.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
        <span>Voltar para a Vitrine</span>
    </a>
    <span class="text-light-on-surface-variant" aria-hidden="true">/</span>
    <span id="detailCategoryCrumb" class="font-body text-body-md text-light-on-surface-variant">Catálogo</span>
    <span class="text-light-on-surface-variant" aria-hidden="true">/</span>
    <span id="detailBreadcrumb" class="font-mono text-mono-md text-light-on-surface">Produto</span>
</nav>

<section id="productDetailContainer" class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl shadow-sm">
    <div class="rounded-lg border border-dashed border-light-outline-variant bg-light-surface-container-low p-8 text-center text-light-on-surface-variant">
        <strong class="block font-headline text-title-md text-light-on-surface mb-1.5">Carregando produto...</strong>
        <p class="text-body-md">Buscando informações em <code>GET /api/products/{id}</code>.</p>
    </div>
</section>

<section id="relatedSection" class="hidden flex-col gap-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl shadow-sm">
    <div>
        <h2 class="font-headline text-title-lg text-light-on-surface">Produtos relacionados</h2>
        <p class="font-body text-body-md text-light-on-surface-variant">Outros itens recomendados para o seu setup.</p>
    </div>
    <div id="relatedGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch mt-4"></div>
</section>
