<?php
use Src\Core\Media;

/** @var string $statusFilter */
/** @var array<int, array<string, mixed>> $orders */
/** @var array{confirmed_revenue: float, confirmed_count: int, cancelled_count: int} $summary */
/** @var string|null $todoHint */

$chipClass = static fn (bool $active): string => $active
    ? 'inline-flex items-center rounded border border-light-primary bg-light-primary px-3.5 py-1.5 font-label text-label-sm text-light-on-primary'
    : 'inline-flex items-center rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-1.5 font-label text-label-sm text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low';
?>
<section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <article class="flex flex-col gap-1 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4">
        <span class="font-label text-label-sm text-light-on-surface-variant">Receita confirmada</span>
        <strong class="font-mono text-headline-md font-semibold text-light-on-surface tabular-nums"><?= Media::money($summary['confirmed_revenue']) ?></strong>
    </article>
    <article class="flex flex-col gap-1 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4">
        <span class="font-label text-label-sm text-light-on-surface-variant">Confirmados</span>
        <strong class="font-mono text-headline-md font-semibold text-light-on-surface tabular-nums"><?= (int) $summary['confirmed_count'] ?></strong>
    </article>
    <article class="flex flex-col gap-1 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-4">
        <span class="font-label text-label-sm text-light-on-surface-variant">Cancelados</span>
        <strong class="font-mono text-headline-md font-semibold text-warning tabular-nums"><?= (int) $summary['cancelled_count'] ?></strong>
    </article>
</section>

<section class="flex flex-col gap-4 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-headline text-title-lg text-light-on-surface">Lista de pedidos</h2>
        <div class="flex flex-wrap items-center gap-2">
            <a href="/admin/pedidos" class="<?= $chipClass($statusFilter === '') ?>">Todos</a>
            <a href="/admin/pedidos?status=confirmed" class="<?= $chipClass($statusFilter === 'confirmed') ?>">Confirmados</a>
            <a href="/admin/pedidos?status=cancelled" class="<?= $chipClass($statusFilter === 'cancelled') ?>">Cancelados</a>
        </div>
    </div>

    <?php if (empty($orders)): ?>
        <?php require BASE_PATH . '/views/partials/todo_notice.php'; ?>
    <?php else: ?>
        <div class="overflow-x-auto rounded-md border border-light-outline-variant">
            <table class="w-full border-collapse text-left text-body-md">
                <thead>
                    <tr class="border-b border-light-outline-variant bg-light-surface-container-low font-label text-label-sm uppercase tracking-wide text-light-on-surface-variant">
                        <th class="px-3.5 py-2.5">ID</th>
                        <th class="px-3.5 py-2.5">Cliente</th>
                        <th class="px-3.5 py-2.5">Cupom</th>
                        <th class="px-3.5 py-2.5 text-right">Total</th>
                        <th class="px-3.5 py-2.5 text-center">Status</th>
                        <th class="px-3.5 py-2.5">Data</th>
                        <th class="px-3.5 py-2.5 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    <?php foreach ($orders as $o):
                        $oId = (int) ($o['id'] ?? 0);
                        $isConfirmed = ($o['status'] ?? '') === 'confirmed';
                    ?>
                        <tr class="hover:bg-light-surface-container-low/60">
                            <td class="px-3.5 py-3 font-mono font-semibold text-light-secondary"><a href="/pedidos/<?= $oId ?>" class="hover:underline">#<?= $oId ?></a></td>
                            <td class="px-3.5 py-3">
                                <strong class="block font-medium"><?= htmlspecialchars((string) ($o['customer_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong>
                                <span class="text-label-sm text-light-on-surface-variant"><?= htmlspecialchars((string) ($o['customer_email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                            </td>
                            <td class="px-3.5 py-3 font-mono text-mono-md"><?= htmlspecialchars((string) ($o['coupon_code'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="px-3.5 py-3 text-right font-mono font-semibold tabular-nums"><?= Media::money((float) ($o['total'] ?? 0)) ?></td>
                            <td class="px-3.5 py-3 text-center">
                                <span class="rounded-sm border px-2 py-0.5 font-label text-label-sm <?= $isConfirmed ? 'border-success/30 bg-success-container text-on-success-container' : 'border-light-error/30 bg-light-error-container text-light-on-error-container' ?>">
                                    <?= $isConfirmed ? 'Confirmado' : 'Cancelado' ?>
                                </span>
                            </td>
                            <td class="px-3.5 py-3 font-mono text-label-sm text-light-on-surface-variant"><?= htmlspecialchars((string) ($o['created_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="px-3.5 py-3 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="/pedidos/<?= $oId ?>" class="rounded border border-light-outline-variant px-2.5 py-1 font-label text-label-sm hover:border-light-outline hover:bg-light-surface-container-low">Ver</a>
                                    <?php if ($isConfirmed): ?>
                                        <form method="POST" action="/pedidos/<?= $oId ?>/cancelar" onsubmit="return confirm('Cancelar Pedido #<?= $oId ?> e estornar estoque?')">
                                            <input type="hidden" name="redirect_to" value="/admin/pedidos">
                                            <button type="submit" class="rounded border border-light-error/35 px-2.5 py-1 font-label text-label-sm text-light-error hover:bg-light-error-container">Cancelar</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
