<?php /** @var int $lowStockThreshold */ ?>
<div class="flex flex-wrap items-end justify-between gap-gutter-md">
    <div class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Admin Produtos &amp; Estoque</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Consome <code>GET /api/products?include_inactive=1</code>, <code>POST /api/products</code> e <code>PATCH /api/products/{id}/stock</code>.</p>
    </div>
    <button type="button" id="openNewProductBtn" class="inline-flex items-center gap-1.5 rounded-full bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
        <span>Novo Produto</span>
    </button>
</div>

<section aria-label="Indicadores do catálogo" class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-lg">
    <article class="flex flex-col gap-1.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg shadow-sm">
        <span class="font-label text-label-sm text-light-on-surface-variant">Produtos ativos</span>
        <strong id="adminKpiActive" class="font-headline text-headline-lg text-light-primary tabular-nums">0</strong>
        <span id="adminKpiTotalFoot" class="text-label-sm text-light-on-surface-variant">0 no catálogo total</span>
    </article>
    <article class="flex flex-col gap-1.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg shadow-sm">
        <span class="font-label text-label-sm text-light-on-surface-variant">Estoque baixo</span>
        <strong id="adminKpiLowStock" class="font-headline text-headline-lg text-warning tabular-nums">0</strong>
        <span class="text-label-sm text-light-on-surface-variant">Ativos com estoque ≤ <?= (int) $lowStockThreshold ?> un.</span>
    </article>
    <article class="flex flex-col gap-1.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg shadow-sm">
        <span class="font-label text-label-sm text-light-on-surface-variant">Esgotados</span>
        <strong id="adminKpiOutStock" class="font-headline text-headline-lg text-light-error tabular-nums">0</strong>
        <span class="text-label-sm text-light-on-surface-variant">Ativos com estoque igual a 0</span>
    </article>
</section>

<section class="flex flex-col gap-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div>
            <h2 class="font-headline text-title-lg text-light-on-surface">Catálogo administrativo</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Inclui produtos inativos para auditoria e reposição de estoque.</p>
        </div>
        <button type="button" id="adminProductsReload" class="inline-flex items-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-1.5 font-label text-label-sm text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">refresh</span>
            <span>Atualizar</span>
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-body-md">
            <thead>
                <tr class="bg-light-surface-container-low font-label text-label-sm uppercase tracking-wide text-light-on-surface-variant">
                    <th class="rounded-l-md px-3 py-3">SKU</th>
                    <th class="px-3 py-3">Produto</th>
                    <th class="px-3 py-3">Categoria</th>
                    <th class="px-3 py-3 text-right">Preço</th>
                    <th class="px-3 py-3 text-center">Estoque</th>
                    <th class="px-3 py-3 text-center">Status</th>
                    <th class="rounded-r-md px-3 py-3 text-right">Ações</th>
                </tr>
            </thead>
            <tbody id="productsTableBody" class="divide-y divide-light-surface-container"></tbody>
        </table>
    </div>
</section>

<!-- MODAL: NOVO PRODUTO -->
<div id="productModal" class="hidden fixed inset-0 z-50 grid place-items-center p-5" role="dialog" aria-modal="true" aria-labelledby="productModalTitle">
    <div class="fixed inset-0 bg-light-on-surface/45 backdrop-blur-[2px]" data-close-modal="productModal"></div>
    <div class="relative z-10 w-full max-w-lg rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl shadow-2xl">
        <div class="mb-4 flex items-center justify-between">
            <h3 id="productModalTitle" class="font-headline text-title-lg text-light-on-surface">Novo Produto</h3>
            <button type="button" data-close-modal="productModal" aria-label="Fechar" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container-low">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>
        <form id="newProductForm" class="flex flex-col gap-3.5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="mb-1 block font-label text-label-lg text-light-on-surface" for="prodSku">SKU</label>
                    <input id="prodSku" type="text" placeholder="PER-010" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2 font-mono text-mono-md uppercase focus:border-light-primary focus:ring-light-primary/20">
                </div>
                <div>
                    <label class="mb-1 block font-label text-label-lg text-light-on-surface" for="prodCategory">Categoria</label>
                    <input id="prodCategory" type="text" placeholder="Periféricos" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md focus:border-light-primary focus:ring-light-primary/20">
                </div>
            </div>
            <div>
                <label class="mb-1 block font-label text-label-lg text-light-on-surface" for="prodName">Nome do produto</label>
                <input id="prodName" type="text" placeholder="Mousepad Speed XL" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md focus:border-light-primary focus:ring-light-primary/20">
            </div>
            <div>
                <label class="mb-1 block font-label text-label-lg text-light-on-surface" for="prodDescription">Descrição (opcional)</label>
                <textarea id="prodDescription" rows="3" placeholder="Detalhes técnicos e diferenciais do produto..." class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md focus:border-light-primary focus:ring-light-primary/20"></textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="mb-1 block font-label text-label-lg text-light-on-surface" for="prodPrice">Preço (R$)</label>
                    <input id="prodPrice" type="number" step="0.01" min="0.01" placeholder="89.90" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2 font-mono text-mono-md focus:border-light-primary focus:ring-light-primary/20">
                </div>
                <div>
                    <label class="mb-1 block font-label text-label-lg text-light-on-surface" for="prodStock">Estoque inicial</label>
                    <input id="prodStock" type="number" step="1" min="0" value="10" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2 font-mono text-mono-md focus:border-light-primary focus:ring-light-primary/20">
                </div>
            </div>
            <div class="mt-2 flex justify-end gap-2.5">
                <button type="button" data-close-modal="productModal" class="rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-5 py-2 font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">Cancelar</button>
                <button type="submit" class="rounded-full bg-light-primary px-6 py-2 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">Salvar Produto</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: AJUSTAR ESTOQUE -->
<div id="stockModal" class="hidden fixed inset-0 z-50 grid place-items-center p-5" role="dialog" aria-modal="true" aria-labelledby="stockModalTitle">
    <div class="fixed inset-0 bg-light-on-surface/45 backdrop-blur-[2px]" data-close-modal="stockModal"></div>
    <div class="relative z-10 w-full max-w-lg rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl shadow-2xl">
        <div class="mb-2 flex items-center justify-between">
            <h3 id="stockModalTitle" class="font-headline text-title-lg text-light-on-surface">Ajustar Estoque</h3>
            <button type="button" data-close-modal="stockModal" aria-label="Fechar" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container-low">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>
        <p id="stockProductLabel" class="mb-4 text-body-md text-light-on-surface-variant"></p>
        <form id="stockForm" class="flex flex-col gap-3.5">
            <input type="hidden" id="stockProductId">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="mb-1 block font-label text-label-lg text-light-on-surface" for="stockType">Tipo de movimentação</label>
                    <select id="stockType" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md focus:border-light-primary focus:ring-light-primary/20">
                        <option value="in">Entrada (+)</option>
                        <option value="out">Saída (-)</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block font-label text-label-lg text-light-on-surface" for="stockQuantity">Quantidade</label>
                    <input id="stockQuantity" type="number" step="1" min="1" value="1" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2 font-mono text-mono-md focus:border-light-primary focus:ring-light-primary/20">
                </div>
            </div>
            <div>
                <label class="mb-1 block font-label text-label-lg text-light-on-surface" for="stockReason">Motivo (auditoria em stock_movements)</label>
                <input id="stockReason" type="text" placeholder="Ex.: Reposição de fornecedor / Avaria" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2 text-body-md focus:border-light-primary focus:ring-light-primary/20">
            </div>
            <div class="mt-2 flex justify-end gap-2.5">
                <button type="button" data-close-modal="stockModal" class="rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-5 py-2 font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">Cancelar</button>
                <button type="submit" class="rounded-full bg-light-primary px-6 py-2 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">Confirmar Ajuste</button>
            </div>
        </form>
    </div>
</div>
