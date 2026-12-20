<nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2">
    <a href="/pedidos" class="inline-flex items-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-1.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
        <span>Voltar para Pedidos</span>
    </a>
    <span class="text-light-on-surface-variant" aria-hidden="true">/</span>
    <span id="orderBreadcrumb" class="font-mono text-mono-md text-light-on-surface">Pedido</span>
</nav>

<div id="orderCreatedBanner" class="hidden flex-wrap items-center justify-between gap-gutter-md rounded-lg border border-success bg-success-container p-gutter-lg text-on-success-container">
    <div class="flex flex-wrap items-center gap-2.5">
        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">check_circle</span>
        <strong class="font-headline text-title-md">Pedido confirmado com sucesso!</strong>
        <span class="text-body-md">Estoque atualizado e registro gravado em <code>stock_movements</code>.</span>
    </div>
    <a href="/" class="rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-1.5 font-label text-label-sm text-light-on-surface hover:bg-light-surface-container-low">Voltar à Vitrine</a>
</div>

<section id="orderDetailContainer" class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl shadow-sm">
    <div class="rounded-lg border border-dashed border-light-outline-variant bg-light-surface-container-low p-8 text-center text-light-on-surface-variant">
        <strong class="block font-headline text-title-md text-light-on-surface mb-1.5">Carregando pedido...</strong>
        <p class="text-body-md">Buscando dados em <code>GET /api/orders/{id}</code>.</p>
    </div>
</section>
