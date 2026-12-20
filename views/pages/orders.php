<div class="page-head">
    <div>
        <h1>Pedidos</h1>
        <p class="muted">Histórico completo com filtro de status (<code>GET /api/orders</code>) e cancelamento com estorno.</p>
    </div>
    <a href="/" class="btn btn-primary">
        <span class="material-symbols-outlined" aria-hidden="true">add</span>
        <span>Novo Pedido</span>
    </a>
</div>

<section class="kpi-grid" aria-label="Resumo de pedidos">
    <article class="kpi-card">
        <span class="kpi-label">Faturamento confirmado</span>
        <strong class="kpi-value" id="ordersKpiRevenue">R$ 0,00</strong>
        <span class="kpi-foot">Pedidos com status <code>confirmed</code></span>
    </article>
    <article class="kpi-card">
        <span class="kpi-label">Pedidos confirmados</span>
        <strong class="kpi-value" id="ordersKpiConfirmed">0</strong>
        <span class="kpi-foot">Concluídos com baixa de estoque</span>
    </article>
    <article class="kpi-card">
        <span class="kpi-label">Pedidos cancelados</span>
        <strong class="kpi-value kpi-warn" id="ordersKpiCancelled">0</strong>
        <span class="kpi-foot">Estornados em <code>stock_movements</code></span>
    </article>
</section>

<section class="card">
    <div class="card-header">
        <div>
            <h2>Histórico</h2>
            <p class="muted">Clique em "Ver comprovante" para abrir <code>/pedidos/{id}</code>.</p>
        </div>
        <div class="chips-row" id="orderStatusFilter">
            <button type="button" class="chip active" data-status="">Todos</button>
            <button type="button" class="chip" data-status="confirmed">Confirmados</button>
            <button type="button" class="chip" data-status="cancelled">Cancelados</button>
        </div>
    </div>

    <div id="ordersList" class="orders-list"></div>
</section>
