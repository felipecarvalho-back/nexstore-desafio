<?php
use App\Core\Media;

/** @var int $orderId */
/** @var array<string, mixed>|null $order */
/** @var bool $justCreated */
/** @var string|null $todoHint */
?>
<nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2">
    <a href="/pedidos" class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-1.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low">
        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
        <span>Voltar para Pedidos</span>
    </a>
    <span class="text-light-on-surface-variant" aria-hidden="true">/</span>
    <span class="font-mono text-mono-md text-light-on-surface">#<?= $orderId ?></span>
</nav>

<?php if (!empty($justCreated)): ?>
<div class="flex flex-wrap items-center justify-between gap-gutter-md rounded-lg border border-success/35 bg-success-container p-gutter-lg text-on-success-container">
    <div class="flex flex-wrap items-center gap-2.5">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>
        <strong class="font-headline text-title-md">Pedido confirmado com sucesso!</strong>
        <span class="text-body-md">Estoque atualizado e registro gravado em <code>stock_movements</code>.</span>
    </div>
    <a href="/" class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-1.5 font-label text-label-sm text-light-on-surface hover:bg-light-surface-container-low">Voltar à Vitrine</a>
</div>
<?php endif; ?>

<section class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
    <?php if ($order === null): ?>
        <?php if (!empty($todoHint)): ?>
            <?php require BASE_PATH . '/views/partials/todo_notice.php'; ?>
        <?php else: ?>
            <div class="rounded-lg border border-dashed border-light-outline-variant bg-light-surface-container-low p-8 text-center text-light-on-surface-variant">
                <strong class="mb-1.5 block font-headline text-title-md text-light-on-surface">Pedido não encontrado</strong>
                <p class="mb-4 text-body-md">Verifique o número informado.</p>
                <a href="/pedidos" class="inline-flex rounded bg-light-primary px-4 py-2 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">Ver Pedidos</a>
            </div>
        <?php endif; ?>
    <?php else:
        $isConfirmed = ($order['status'] ?? '') === 'confirmed';
    ?>
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="font-mono text-headline-md font-semibold text-light-on-surface">Pedido #<?= (int) $order['id'] ?></h1>
                    <span class="rounded-sm border px-2.5 py-0.5 font-label text-label-sm <?= $isConfirmed ? 'border-success/30 bg-success-container text-on-success-container' : 'border-light-error/30 bg-light-error-container text-light-on-error-container' ?>">
                        <?= $isConfirmed ? 'Confirmado' : 'Cancelado' ?>
                    </span>
                </div>
                <p class="mt-1 text-body-md text-light-on-surface-variant">Realizado em <?= htmlspecialchars((string) ($order['created_at'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="/pedidos" class="rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-label text-label-lg text-light-on-surface hover:border-light-outline hover:bg-light-surface-container-low">Voltar</a>
                <?php if ($isConfirmed): ?>
                    <form method="POST" action="/pedidos/<?= (int) $order['id'] ?>/cancelar" onsubmit="return confirm('Confirmar cancelamento do Pedido #<?= (int) $order['id'] ?> e estorno do estoque?')">
                        <input type="hidden" name="redirect_to" value="/pedidos/<?= (int) $order['id'] ?>">
                        <button type="submit" class="rounded border border-light-error/35 bg-light-surface-container-lowest px-3.5 py-2 font-label text-label-lg text-light-error hover:bg-light-error-container hover:text-light-on-error-container">Cancelar &amp; Estornar</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-3.5"><span class="block text-label-sm text-light-on-surface-variant">Cliente</span><strong class="text-body-md"><?= htmlspecialchars((string) ($order['customer_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong></div>
            <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-3.5"><span class="block text-label-sm text-light-on-surface-variant">E-mail</span><strong class="text-body-md"><?= htmlspecialchars((string) ($order['customer_email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong></div>
            <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-3.5"><span class="block text-label-sm text-light-on-surface-variant">Cupom aplicado</span><strong class="font-mono text-mono-md"><?= htmlspecialchars((string) ($order['coupon_code'] ?? 'Nenhum'), ENT_QUOTES, 'UTF-8') ?></strong></div>
            <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-3.5"><span class="block text-label-sm text-light-on-surface-variant">Cancelado em</span><strong class="text-body-md"><?= htmlspecialchars((string) ($order['cancelled_at'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></strong></div>
        </div>

        <div class="mb-6 overflow-x-auto rounded-md border border-light-outline-variant">
            <table class="w-full border-collapse text-left text-body-md">
                <thead>
                    <tr class="border-b border-light-outline-variant bg-light-surface-container-low font-label text-label-sm uppercase tracking-wide text-light-on-surface-variant">
                        <th class="px-3.5 py-2.5">SKU</th>
                        <th class="px-3.5 py-2.5">Produto</th>
                        <th class="px-3.5 py-2.5 text-center">Qtd</th>
                        <th class="px-3.5 py-2.5 text-right">Unitário</th>
                        <th class="px-3.5 py-2.5 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    <?php foreach (($order['items'] ?? []) as $it): ?>
                        <tr class="hover:bg-light-surface-container-low/60">
                            <td class="px-3.5 py-3"><code><?= htmlspecialchars((string) ($it['sku'] ?? ''), ENT_QUOTES, 'UTF-8') ?></code></td>
                            <td class="px-3.5 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="<?= htmlspecialchars(Media::productImage($it), ENT_QUOTES, 'UTF-8') ?>" alt="" class="h-10 w-10 shrink-0 rounded border border-light-outline-variant object-cover">
                                    <a href="/produtos/<?= (int) ($it['product_id'] ?? 0) ?>" class="font-medium hover:text-light-secondary"><?= htmlspecialchars((string) ($it['product_name'] ?? 'Produto'), ENT_QUOTES, 'UTF-8') ?></a>
                                </div>
                            </td>
                            <td class="px-3.5 py-3 text-center font-mono"><?= (int) ($it['quantity'] ?? 0) ?></td>
                            <td class="px-3.5 py-3 text-right font-mono tabular-nums"><?= Media::money((float) ($it['unit_price'] ?? 0)) ?></td>
                            <td class="px-3.5 py-3 text-right font-mono font-semibold tabular-nums"><?= Media::money((float) ($it['line_total'] ?? 0)) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <dl class="ml-auto flex max-w-sm flex-col gap-2.5 rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg">
            <div class="flex justify-between text-body-md text-light-on-surface-variant"><dt>Subtotal</dt><dd class="font-mono font-medium text-light-on-surface tabular-nums"><?= Media::money((float) ($order['subtotal'] ?? 0)) ?></dd></div>
            <div class="flex justify-between text-body-md text-light-on-surface-variant"><dt>Desconto</dt><dd class="font-mono font-medium text-success tabular-nums">- <?= Media::money((float) ($order['discount'] ?? 0)) ?></dd></div>
            <div class="flex justify-between border-t border-light-outline-variant pt-2.5"><dt class="font-headline text-title-md">Total</dt><dd class="font-mono text-title-lg font-semibold text-light-on-surface tabular-nums"><?= Media::money((float) ($order['total'] ?? 0)) ?></dd></div>
        </dl>
    <?php endif; ?>
</section>
