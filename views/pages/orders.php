<div class="flex flex-wrap items-end justify-between gap-gutter-md">
    <div class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Pedidos</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Histórico completo com filtro de status (<code>GET /api/orders</code>) e cancelamento com estorno.</p>
    </div>
    <a href="/" class="inline-flex items-center gap-1.5 rounded-full bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
        <span>Novo Pedido</span>
    </a>
</div>

<section aria-label="Resumo de pedidos" class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-lg">
    <article class="flex flex-col gap-1.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg shadow-sm">
        <span class="font-label text-label-sm text-light-on-surface-variant">Faturamento confirmado</span>
        <strong id="ordersKpiRevenue" class="font-headline text-headline-lg text-light-primary tabular-nums">R$ 0,00</strong>
        <span class="text-label-sm text-light-on-surface-variant">Pedidos com status <code>confirmed</code></span>
    </article>
    <article class="flex flex-col gap-1.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg shadow-sm">
        <span class="font-label text-label-sm text-light-on-surface-variant">Pedidos confirmados</span>
        <strong id="ordersKpiConfirmed" class="font-headline text-headline-lg text-light-primary tabular-nums">0</strong>
        <span class="text-label-sm text-light-on-surface-variant">Concluídos com baixa de estoque</span>
    </article>
    <article class="flex flex-col gap-1.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg shadow-sm">
        <span class="font-label text-label-sm text-light-on-surface-variant">Pedidos cancelados</span>
        <strong id="ordersKpiCancelled" class="font-headline text-headline-lg text-warning tabular-nums">0</strong>
        <span class="text-label-sm text-light-on-surface-variant">Estornados em <code>stock_movements</code></span>
    </article>
</section>

<section class="flex flex-col gap-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div>
            <h2 class="font-headline text-title-lg text-light-on-surface">Histórico</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Clique em "Ver comprovante" para abrir <code>/pedidos/{id}</code>.</p>
        </div>
        <div id="orderStatusFilter" class="flex flex-wrap items-center gap-2">
            <button type="button" data-status="" class="status-chip inline-flex items-center rounded-full border border-light-primary bg-light-primary px-4 py-1.5 font-label text-label-lg text-light-on-primary transition-colors duration-state-change ease-state-change">Todos</button>
            <button type="button" data-status="confirmed" class="status-chip inline-flex items-center rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-1.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">Confirmados</button>
            <button type="button" data-status="cancelled" class="status-chip inline-flex items-center rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-1.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">Cancelados</button>
        </div>
    </div>

    <div id="ordersList" class="flex flex-col gap-gutter-md"></div>
</section>
