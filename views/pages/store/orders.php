<?php
use App\Core\Media;

/** @var string $statusFilter */
/** @var array<int, array<string, mixed>> $orders */
/** @var array{confirmed_revenue: float, confirmed_count: int, cancelled_count: int} $summary */
/** @var string|null $todoHint */

$chipClass = static fn (bool $active): string => $active
    ? 'inline-flex items-center rounded border border-light-primary bg-light-primary px-3.5 py-1.5 font-label text-label-lg text-light-on-primary'
    : 'inline-flex items-center rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-1.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low';
?>
<div class="flex flex-wrap items-end justify-between gap-gutter-md">
    <div class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Meus Pedidos</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Histórico renderizado via MVC com cancelamento e estorno transacional.</p>
    </div>
    <a href="/" class="inline-flex items-center gap-1.5 rounded bg-light-primary px-4 py-2 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container">
        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">add</span>
        <span>Novo Pedido</span>
    </a>
</div>

<section aria-label="Resumo de pedidos" class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-lg">
    <article class="flex flex-col gap-1.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <span class="font-label text-label-sm text-light-on-surface-variant">Faturamento confirmado</span>
        <strong class="font-mono text-headline-md font-semibold text-light-on-surface tabular-nums"><?= Media::money($summary['confirmed_revenue']) ?></strong>
        <span class="text-label-sm text-light-on-surface-variant">Pedidos com status <code>confirmed</code></span>
    </article>
    <article class="flex flex-col gap-1.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <span class="font-label text-label-sm text-light-on-surface-variant">Pedidos confirmados</span>
        <strong class="font-mono text-headline-md font-semibold text-light-on-surface tabular-nums"><?= (int) $summary['confirmed_count'] ?></strong>
        <span class="text-label-sm text-light-on-surface-variant">Concluídos com baixa de estoque</span>
    </article>
    <article class="flex flex-col gap-1.5 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
        <span class="font-label text-label-sm text-light-on-surface-variant">Pedidos cancelados</span>
        <strong class="font-mono text-headline-md font-semibold text-warning tabular-nums"><?= (int) $summary['cancelled_count'] ?></strong>
        <span class="text-label-sm text-light-on-surface-variant">Estornados em <code>stock_movements</code></span>
    </article>
</section>

<section class="flex flex-col gap-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
        <div>
            <h2 class="font-headline text-title-lg text-light-on-surface">Histórico</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Clique em "Ver comprovante" para abrir os detalhes do pedido.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="/pedidos" class="<?= $chipClass($statusFilter === '') ?>">Todos</a>
            <a href="/pedidos?status=confirmed" class="<?= $chipClass($statusFilter === 'confirmed') ?>">Confirmados</a>
            <a href="/pedidos?status=cancelled" class="<?= $chipClass($statusFilter === 'cancelled') ?>">Cancelados</a>
        </div>
    </div>

    <div class="flex flex-col gap-gutter-md">
        <?php if (empty($orders)): ?>
            <?php if (!empty($todoHint)): ?>
                <?php require BASE_PATH . '/views/partials/todo_notice.php'; ?>
            <?php else: ?>
                <div class="rounded-lg border border-dashed border-light-outline-variant bg-light-surface-container-low p-8 text-center text-light-on-surface-variant">
                    <strong class="mb-1.5 block font-headline text-title-md text-light-on-surface">Nenhum pedido encontrado</strong>
                    <p class="mb-4 text-body-md">Finalize uma compra na vitrine para aparecer aqui.</p>
                    <a href="/" class="inline-flex rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">Explorar catálogo</a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <?php foreach ($orders as $o):
                $oId = (int) ($o['id'] ?? 0);
                $isConfirmed = ($o['status'] ?? '') === 'confirmed';
            ?>
                <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg transition-colors duration-state-change hover:border-light-outline">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="/pedidos/<?= $oId ?>" class="font-mono text-title-md font-semibold text-light-secondary hover:underline">Pedido #<?= $oId ?></a>
                                <span class="rounded-sm border px-2 py-0.5 font-label text-label-sm <?= $isConfirmed ? 'border-success/30 bg-success-container text-on-success-container' : 'border-light-error/30 bg-light-error-container text-light-on-error-container' ?>">
                                    <?= $isConfirmed ? 'Confirmado' : 'Cancelado' ?>
                                </span>
                                <?php if (!empty($o['coupon_code'])): ?>
                                    <span class="rounded-sm border border-light-outline-variant bg-light-surface-container-low px-2 py-0.5 font-mono text-mono-md text-light-on-surface"><?= htmlspecialchars((string) $o['coupon_code'], ENT_QUOTES, 'UTF-8') ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="mt-1 text-body-md text-light-on-surface-variant">
                                <?= htmlspecialchars((string) ($o['customer_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars((string) ($o['customer_email'] ?? ''), ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars((string) ($o['created_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="/pedidos/<?= $oId ?>" class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-1.5 font-label text-label-sm text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low">Ver comprovante</a>
                            <?php if ($isConfirmed): ?>
                                <form method="POST" action="/pedidos/<?= $oId ?>/cancelar" onsubmit="return confirm('Confirmar cancelamento do Pedido #<?= $oId ?> e estorno do estoque?')">
                                    <input type="hidden" name="redirect_to" value="/pedidos">
                                    <button type="submit" class="rounded border border-light-error/35 bg-light-surface-container-lowest px-3.5 py-1.5 font-label text-label-sm text-light-error transition-colors duration-state-change hover:bg-light-error-container hover:text-light-on-error-container">Cancelar &amp; Estornar</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-light-outline-variant pt-3 text-body-md">
                        <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums"><?= count($o['items'] ?? []) ?> item(ns) · Subtotal: <?= Media::money((float) ($o['subtotal'] ?? 0)) ?> · Desconto: -<?= Media::money((float) ($o['discount'] ?? 0)) ?></span>
                        <strong class="font-mono text-title-md text-light-on-surface tabular-nums">Total: <?= Media::money((float) ($o['total'] ?? 0)) ?></strong>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
