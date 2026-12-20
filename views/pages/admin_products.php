<?php /** @var int $lowStockThreshold */ ?>
<div class="page-head">
    <div>
        <h1>Admin Produtos &amp; Estoque</h1>
        <p class="muted">Consome <code>GET /api/products?include_inactive=1</code>, <code>POST /api/products</code> e <code>PATCH /api/products/{id}/stock</code>.</p>
    </div>
    <button type="button" id="openNewProductBtn" class="btn btn-primary">
        <span class="material-symbols-outlined" aria-hidden="true">add</span>
        <span>Novo Produto</span>
    </button>
</div>

<section class="kpi-grid" aria-label="Indicadores do catálogo">
    <article class="kpi-card">
        <span class="kpi-label">Produtos ativos</span>
        <strong class="kpi-value" id="adminKpiActive">0</strong>
        <span class="kpi-foot" id="adminKpiTotalFoot">0 no catálogo total</span>
    </article>
    <article class="kpi-card">
        <span class="kpi-label">Estoque baixo</span>
        <strong class="kpi-value kpi-warn" id="adminKpiLowStock">0</strong>
        <span class="kpi-foot">Ativos com estoque ≤ <?= (int) $lowStockThreshold ?> un.</span>
    </article>
    <article class="kpi-card">
        <span class="kpi-label">Esgotados</span>
        <strong class="kpi-value kpi-danger" id="adminKpiOutStock">0</strong>
        <span class="kpi-foot">Ativos com estoque igual a 0</span>
    </article>
</section>

<section class="card">
    <div class="card-header">
        <div>
            <h2>Catálogo administrativo</h2>
            <p class="muted">Inclui produtos inativos para auditoria e reposição de estoque.</p>
        </div>
        <button type="button" id="adminProductsReload" class="btn btn-ghost btn-sm">
            <span class="material-symbols-outlined" aria-hidden="true">refresh</span>
            <span>Atualizar</span>
        </button>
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
</section>

<!-- MODAL: NOVO PRODUTO -->
<div id="productModal" class="modal hidden" role="dialog" aria-modal="true" aria-labelledby="productModalTitle">
    <div class="modal-backdrop" data-close-modal="productModal"></div>
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 id="productModalTitle">Novo Produto</h3>
            <button type="button" class="icon-close" data-close-modal="productModal" aria-label="Fechar">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form id="newProductForm" class="stack">
            <div class="form-row">
                <div>
                    <label class="field-label" for="prodSku">SKU</label>
                    <input id="prodSku" class="input mono uppercase" type="text" placeholder="PER-010" required>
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
            <div>
                <label class="field-label" for="prodDescription">Descrição (opcional)</label>
                <textarea id="prodDescription" class="input" rows="3" placeholder="Detalhes técnicos e diferenciais do produto..."></textarea>
            </div>
            <div class="form-row">
                <div>
                    <label class="field-label" for="prodPrice">Preço (R$)</label>
                    <input id="prodPrice" class="input mono" type="number" step="0.01" min="0.01" placeholder="89.90" required>
                </div>
                <div>
                    <label class="field-label" for="prodStock">Estoque inicial</label>
                    <input id="prodStock" class="input mono" type="number" step="1" min="0" value="10" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-close-modal="productModal">Cancelar</button>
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
            <button type="button" class="icon-close" data-close-modal="stockModal" aria-label="Fechar">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <p class="muted" id="stockProductLabel" style="margin-bottom:14px;"></p>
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
                    <input id="stockQuantity" class="input mono" type="number" step="1" min="1" value="1" required>
                </div>
            </div>
            <div>
                <label class="field-label" for="stockReason">Motivo (auditoria em stock_movements)</label>
                <input id="stockReason" class="input" type="text" placeholder="Ex.: Reposição de fornecedor / Avaria" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-close-modal="stockModal">Cancelar</button>
                <button type="submit" class="btn btn-primary">Confirmar Ajuste</button>
            </div>
        </form>
    </div>
</div>
