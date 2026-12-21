<?php
use Src\Core\Media;

/** @var array{confirmed_revenue: float, confirmed_orders: int, active_products: int, low_stock_count: int} $stats */
/** @var array<int, array<string, mixed>> $recentOrders */
/** @var array<int, array<string, mixed>> $recentMovements */
/** @var string|null $todoHint */
/** @var int $lowStockThreshold */
?>
<!-- 4 Cards KPI do Dashboard -->
<section aria-label="Métricas principais" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <article class="flex flex-col gap-1.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4">
        <div class="flex items-center justify-between">
            <span class="font-label text-label-sm text-light-on-surface-variant">Faturamento confirmado</span>
            <span class="inline-flex h-7 w-7 items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface">
                <span class="material-symbols-outlined text-[16px]">payments</span>
            </span>
        </div>
        <strong class="font-mono text-headline-md font-semibold text-light-on-surface tabular-nums"><?= Media::money($stats['confirmed_revenue']) ?></strong>
        <span class="text-label-sm text-light-on-surface-variant">Soma de pedidos <code>confirmed</code></span>
    </article>

    <article class="flex flex-col gap-1.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4">
        <div class="flex items-center justify-between">
            <span class="font-label text-label-sm text-light-on-surface-variant">Pedidos confirmados</span>
            <span class="inline-flex h-7 w-7 items-center justify-center rounded border border-success/30 bg-success-container text-on-success-container">
                <span class="material-symbols-outlined text-[16px]">shopping_bag</span>
            </span>
        </div>
        <strong class="font-mono text-headline-md font-semibold text-light-on-surface tabular-nums"><?= (int) $stats['confirmed_orders'] ?></strong>
        <a href="/admin/pedidos" class="text-label-sm font-medium text-light-secondary hover:underline">Ver todos os pedidos →</a>
    </article>

    <article class="flex flex-col gap-1.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4">
        <div class="flex items-center justify-between">
            <span class="font-label text-label-sm text-light-on-surface-variant">SKUs ativos</span>
            <span class="inline-flex h-7 w-7 items-center justify-center rounded border border-light-outline-variant bg-light-surface-container-low text-light-on-surface">
                <span class="material-symbols-outlined text-[16px]">inventory_2</span>
            </span>
        </div>
        <strong class="font-mono text-headline-md font-semibold text-light-on-surface tabular-nums"><?= (int) $stats['active_products'] ?></strong>
        <a href="/admin/produtos" class="text-label-sm font-medium text-light-secondary hover:underline">Gerenciar catálogo →</a>
    </article>

    <article class="flex flex-col gap-1.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4">
        <div class="flex items-center justify-between">
            <span class="font-label text-label-sm text-light-on-surface-variant">Alertas de estoque</span>
            <span class="inline-flex h-7 w-7 items-center justify-center rounded border border-warning/30 bg-warning-container text-on-warning-container">
                <span class="material-symbols-outlined text-[16px]">warning</span>
            </span>
        </div>
        <strong class="font-mono text-headline-md font-semibold text-warning tabular-nums"><?= (int) $stats['low_stock_count'] ?></strong>
        <span class="text-label-sm text-light-on-surface-variant">Ativos com estoque ≤ <?= (int) $lowStockThreshold ?> un.</span>
    </article>
</section>

<!-- Atalhos rápidos -->
<section class="flex flex-wrap items-center justify-between gap-4 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
    <div>
        <h2 class="font-headline text-title-md text-light-on-surface">Ações rápidas do Backoffice</h2>
        <p class="text-body-md text-light-on-surface-variant">Navegue pelas áreas administrativas do mini e-commerce.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="/admin/produtos" class="inline-flex items-center gap-1.5 rounded bg-light-primary px-3.5 py-2 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container">
            <span class="material-symbols-outlined text-[16px]">add</span>
            <span>Cadastrar / Repor Produto</span>
        </a>
        <a href="/admin/cupons" class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low">
            <span class="material-symbols-outlined text-[16px]">confirmation_number</span>
            <span>Gerenciar Cupons</span>
        </a>
        <a href="/admin/pedidos" class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low">
            <span class="material-symbols-outlined text-[16px]">receipt_long</span>
            <span>Auditar Pedidos</span>
        </a>
    </div>
</section>

<?php require BASE_PATH . '/views/partials/todo_notice.php'; ?>

<!-- 2 Colunas: Últimos Pedidos + Movimentações de Estoque -->
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
    <section class="xl:col-span-7 flex flex-col gap-4 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-headline text-title-lg text-light-on-surface">Últimos pedidos</h2>
                <p class="text-label-sm text-light-on-surface-variant">Vendas recentes registradas em <code>orders</code>.</p>
            </div>
            <a href="/admin/pedidos" class="font-label text-label-sm text-light-secondary hover:underline">Ver todos</a>
        </div>

        <?php if (empty($recentOrders)): ?>
            <div class="rounded-md border border-dashed border-light-outline-variant bg-light-surface-container-low p-6 text-center text-body-md text-light-on-surface-variant">
                Nenhum pedido carregado ainda em <code>$recentOrders</code>.
            </div>
        <?php else: ?>
            <div class="overflow-x-auto rounded-md border border-light-outline-variant">
                <table class="w-full border-collapse text-left text-body-md">
                    <thead>
                        <tr class="border-b border-light-outline-variant bg-light-surface-container-low font-label text-label-sm uppercase text-light-on-surface-variant">
                            <th class="px-3 py-2.5">Pedido</th>
                            <th class="px-3 py-2.5">Cliente</th>
                            <th class="px-3 py-2.5 text-center">Status</th>
                            <th class="px-3 py-2.5 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        <?php foreach ($recentOrders as $ro):
                            $ok = ($ro['status'] ?? '') === 'confirmed';
                        ?>
                            <tr>
                                <td class="px-3 py-2.5 font-mono font-semibold text-light-secondary"><a href="/pedidos/<?= (int) ($ro['id'] ?? 0) ?>" class="hover:underline">#<?= (int) ($ro['id'] ?? 0) ?></a></td>
                                <td class="px-3 py-2.5"><?= htmlspecialchars((string) ($ro['customer_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="px-3 py-2.5 text-center">
                                    <span class="rounded-sm border px-2 py-0.5 font-label text-label-sm <?= $ok ? 'border-success/30 bg-success-container text-on-success-container' : 'border-light-error/30 bg-light-error-container text-light-on-error-container' ?>">
                                        <?= $ok ? 'Confirmado' : 'Cancelado' ?>
                                    </span>
                                </td>
                                <td class="px-3 py-2.5 text-right font-mono font-semibold tabular-nums"><?= Media::money((float) ($ro['total'] ?? 0)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="xl:col-span-5 flex flex-col gap-4 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
        <div>
            <h2 class="font-headline text-title-lg text-light-on-surface">Auditoria de estoque</h2>
            <p class="text-label-sm text-light-on-surface-variant">Últimos eventos da tabela <code>stock_movements</code>.</p>
        </div>

        <?php if (empty($recentMovements)): ?>
            <div class="rounded-md border border-dashed border-light-outline-variant bg-light-surface-container-low p-6 text-center text-body-md text-light-on-surface-variant">
                Nenhuma movimentação carregada ainda em <code>$recentMovements</code>.
            </div>
        <?php else: ?>
            <div class="flex flex-col divide-y divide-light-outline-variant">
                <?php foreach ($recentMovements as $mv):
                    $mType = (string) ($mv['type'] ?? 'in');
                    [$mLabel, $mCls] = match ($mType) {
                        'out' => ['Saída', 'border-warning/30 bg-warning-container text-on-warning-container'],
                        'reversal' => ['Estorno', 'border-light-secondary/25 bg-light-secondary-container text-light-on-secondary-container'],
                        default => ['Entrada', 'border-success/30 bg-success-container text-on-success-container'],
                    };
                ?>
                    <div class="flex items-center justify-between gap-3 py-2.5 first:pt-0 last:pb-0">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="rounded-sm border px-2 py-0.5 font-label text-[11px] <?= $mCls ?>"><?= $mLabel ?></span>
                                <strong class="truncate text-body-md"><?= htmlspecialchars((string) ($mv['product_name'] ?? $mv['sku'] ?? 'Produto'), ENT_QUOTES, 'UTF-8') ?></strong>
                            </div>
                            <span class="block truncate text-label-sm text-light-on-surface-variant"><?= htmlspecialchars((string) ($mv['reason'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <span class="font-mono text-mono-md font-semibold tabular-nums"><?= $mType === 'out' ? '-' : '+' ?><?= (int) ($mv['quantity'] ?? 0) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
