<?php
use Src\Core\Media;

/** @var array<int, array<string, mixed>> $products */
/** @var array{total_count: int, active_count: int, low_stock_count: int, out_of_stock_count: int} $stats */
/** @var string|null $todoHint */
/** @var int $lowStockThreshold */
?>
<div x-data="{ showNewModal: false, stockModal: { open: false, id: 0, label: '' } }" class="flex flex-col gap-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <article class="flex flex-col gap-1 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4">
            <span class="font-label text-label-sm text-light-on-surface-variant">Produtos ativos</span>
            <strong class="font-mono text-headline-md font-semibold text-light-on-surface tabular-nums"><?= (int) $stats['active_count'] ?></strong>
            <span class="text-label-sm text-light-on-surface-variant"><?= (int) $stats['total_count'] ?> no catálogo total</span>
        </article>
        <article class="flex flex-col gap-1 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4">
            <span class="font-label text-label-sm text-light-on-surface-variant">Estoque baixo</span>
            <strong class="font-mono text-headline-md font-semibold text-warning tabular-nums"><?= (int) $stats['low_stock_count'] ?></strong>
            <span class="text-label-sm text-light-on-surface-variant">Ativos ≤ <?= (int) $lowStockThreshold ?> un.</span>
        </article>
        <article class="flex flex-col gap-1 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4">
            <span class="font-label text-label-sm text-light-on-surface-variant">Esgotados</span>
            <strong class="font-mono text-headline-md font-semibold text-light-error tabular-nums"><?= (int) $stats['out_of_stock_count'] ?></strong>
            <span class="text-label-sm text-light-on-surface-variant">Ativos com estoque 0</span>
        </article>
    </div>

    <section class="flex flex-col gap-4 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-headline text-title-lg text-light-on-surface">Catálogo de SKUs</h2>
                <p class="text-body-md text-light-on-surface-variant">Formulários MVC (<code>POST /admin/produtos</code> e <code>POST /admin/produtos/{id}/estoque</code>).</p>
            </div>
            <button type="button" @click="showNewModal = true" class="inline-flex items-center gap-1.5 rounded bg-light-primary px-4 py-2 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container">
                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">add</span>
                <span>Novo Produto</span>
            </button>
        </div>

        <?php if (empty($products)): ?>
            <?php require BASE_PATH . '/views/partials/todo_notice.php'; ?>
        <?php else: ?>
            <div class="overflow-x-auto rounded-md border border-light-outline-variant">
                <table class="w-full border-collapse text-left text-body-md">
                    <thead>
                        <tr class="border-b border-light-outline-variant bg-light-surface-container-low font-label text-label-sm uppercase tracking-wide text-light-on-surface-variant">
                            <th class="px-3.5 py-2.5">SKU</th>
                            <th class="px-3.5 py-2.5">Produto</th>
                            <th class="px-3.5 py-2.5">Categoria</th>
                            <th class="px-3.5 py-2.5 text-right">Preço</th>
                            <th class="px-3.5 py-2.5 text-center">Estoque</th>
                            <th class="px-3.5 py-2.5 text-center">Status</th>
                            <th class="px-3.5 py-2.5 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        <?php foreach ($products as $p):
                            $pId = (int) ($p['id'] ?? 0);
                            $stock = (int) ($p['stock'] ?? 0);
                            $active = !empty($p['active']);
                            $stockTone = $stock <= 0
                                ? 'border-light-error/30 bg-light-error-container text-light-on-error-container'
                                : ($stock <= $lowStockThreshold ? 'border-warning/30 bg-warning-container text-on-warning-container' : 'border-success/30 bg-success-container text-on-success-container');
                            $modalLabel = htmlspecialchars((string) (($p['sku'] ?? '') . ' — ' . ($p['name'] ?? '') . " (atual: {$stock} un.)"), ENT_QUOTES, 'UTF-8');
                        ?>
                            <tr class="hover:bg-light-surface-container-low/60">
                                <td class="px-3.5 py-3"><code><?= htmlspecialchars((string) ($p['sku'] ?? ''), ENT_QUOTES, 'UTF-8') ?></code></td>
                                <td class="px-3.5 py-3">
                                    <div class="flex items-center gap-3">
                                        <img src="<?= htmlspecialchars(Media::productImage($p), ENT_QUOTES, 'UTF-8') ?>" alt="" class="h-10 w-10 shrink-0 rounded border border-light-outline-variant object-cover">
                                        <a href="/produtos/<?= $pId ?>" class="font-medium hover:text-light-secondary"><?= htmlspecialchars((string) ($p['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></a>
                                    </div>
                                </td>
                                <td class="px-3.5 py-3"><span class="rounded-sm border border-light-outline-variant bg-light-surface-container-low px-2 py-0.5 font-label text-label-sm text-light-on-surface-variant"><?= htmlspecialchars((string) ($p['category'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td class="px-3.5 py-3 text-right font-mono tabular-nums"><?= Media::money((float) ($p['price'] ?? 0)) ?></td>
                                <td class="px-3.5 py-3 text-center"><span class="inline-flex rounded-sm border px-2 py-0.5 font-mono text-mono-md <?= $stockTone ?>"><?= $stock ?> un.</span></td>
                                <td class="px-3.5 py-3 text-center">
                                    <span class="inline-flex rounded-sm border px-2 py-0.5 font-label text-label-sm <?= $active ? 'border-light-outline-variant bg-light-surface-container-low text-light-on-surface' : 'border-light-outline-variant bg-light-surface-container text-light-on-surface-variant' ?>">
                                        <?= $active ? 'Ativo' : 'Inativo' ?>
                                    </span>
                                </td>
                                <td class="px-3.5 py-3 text-right">
                                    <button
                                        type="button"
                                        @click="stockModal = { open: true, id: <?= $pId ?>, label: '<?= $modalLabel ?>' }"
                                        class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-label text-label-sm text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low"
                                    >Ajustar estoque</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <!-- MODAL: NOVO PRODUTO -->
    <div x-cloak x-show="showNewModal" @keydown.escape.window="showNewModal = false" class="fixed inset-0 z-50 grid place-items-center p-5" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-light-on-surface/40" @click="showNewModal = false"></div>
        <div class="relative z-10 w-full max-w-lg rounded-lg border border-light-outline bg-light-surface-container-lowest p-6">
            <div class="mb-4 flex items-center justify-between border-b border-light-outline-variant pb-3">
                <h3 class="font-headline text-title-lg text-light-on-surface">Novo Produto</h3>
                <button type="button" @click="showNewModal = false" class="inline-flex h-8 w-8 items-center justify-center rounded border border-light-outline-variant hover:bg-light-surface-container-low">
                    <span class="material-symbols-outlined text-[17px]">close</span>
                </button>
            </div>
            <form method="POST" action="/admin/produtos" class="flex flex-col gap-3.5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block font-label text-label-lg" for="prodSku">SKU</label>
                        <input id="prodSku" name="sku" type="text" placeholder="PER-010" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 font-mono text-mono-md uppercase focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </div>
                    <div>
                        <label class="mb-1 block font-label text-label-lg" for="prodCategory">Categoria</label>
                        <input id="prodCategory" name="category" type="text" placeholder="Periféricos" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </div>
                </div>
                <div>
                    <label class="mb-1 block font-label text-label-lg" for="prodName">Nome do produto</label>
                    <input id="prodName" name="name" type="text" placeholder="Mousepad Speed XL" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                </div>
                <div>
                    <label class="mb-1 block font-label text-label-lg" for="prodDescription">Descrição (opcional)</label>
                    <textarea id="prodDescription" name="description" rows="3" placeholder="Detalhes técnicos..." class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary"></textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block font-label text-label-lg" for="prodPrice">Preço (R$)</label>
                        <input id="prodPrice" name="price" type="number" step="0.01" min="0.01" placeholder="89.90" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 font-mono text-mono-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </div>
                    <div>
                        <label class="mb-1 block font-label text-label-lg" for="prodStock">Estoque inicial</label>
                        <input id="prodStock" name="stock" type="number" step="1" min="0" value="10" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 font-mono text-mono-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </div>
                </div>
                <div class="mt-2 flex justify-end gap-2 border-t border-light-outline-variant pt-3">
                    <button type="button" @click="showNewModal = false" class="rounded border border-light-outline-variant px-4 py-2 font-label text-label-lg hover:bg-light-surface-container-low">Cancelar</button>
                    <button type="submit" class="rounded bg-light-primary px-5 py-2 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">Salvar Produto</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: AJUSTAR ESTOQUE -->
    <div x-cloak x-show="stockModal.open" @keydown.escape.window="stockModal.open = false" class="fixed inset-0 z-50 grid place-items-center p-5" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-light-on-surface/40" @click="stockModal.open = false"></div>
        <div class="relative z-10 w-full max-w-lg rounded-lg border border-light-outline bg-light-surface-container-lowest p-6">
            <div class="mb-2 flex items-center justify-between border-b border-light-outline-variant pb-3">
                <h3 class="font-headline text-title-lg text-light-on-surface">Ajustar Estoque</h3>
                <button type="button" @click="stockModal.open = false" class="inline-flex h-8 w-8 items-center justify-center rounded border border-light-outline-variant hover:bg-light-surface-container-low">
                    <span class="material-symbols-outlined text-[17px]">close</span>
                </button>
            </div>
            <p class="mb-4 mt-2 font-mono text-mono-md text-light-on-surface-variant" x-text="stockModal.label"></p>
            <form method="POST" :action="`/admin/produtos/${stockModal.id}/estoque`" class="flex flex-col gap-3.5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block font-label text-label-lg">Tipo de movimentação</label>
                        <select name="type" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                            <option value="in">Entrada (+)</option>
                            <option value="out">Saída (-)</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block font-label text-label-lg">Quantidade</label>
                        <input name="quantity" type="number" step="1" min="1" value="1" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 font-mono text-mono-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </div>
                </div>
                <div>
                    <label class="mb-1 block font-label text-label-lg">Motivo (auditoria em stock_movements)</label>
                    <input name="reason" type="text" placeholder="Ex.: Reposição de fornecedor / Avaria" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                </div>
                <div class="mt-2 flex justify-end gap-2 border-t border-light-outline-variant pt-3">
                    <button type="button" @click="stockModal.open = false" class="rounded border border-light-outline-variant px-4 py-2 font-label text-label-lg hover:bg-light-surface-container-low">Cancelar</button>
                    <button type="submit" class="rounded bg-light-primary px-5 py-2 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">Confirmar Ajuste</button>
                </div>
            </form>
        </div>
    </div>
</div>
