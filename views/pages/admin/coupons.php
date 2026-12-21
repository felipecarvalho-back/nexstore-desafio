<?php
use Src\Core\Media;

/** @var array<int, array<string, mixed>> $coupons */
/** @var string|null $todoHint */
?>
<div x-data="{ showCouponModal: false }" class="flex flex-col gap-6">
    <section class="flex flex-col gap-4 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-headline text-title-lg text-light-on-surface">Cupons promocionais</h2>
                <p class="text-body-md text-light-on-surface-variant">Seeds incluem cenários válido, valor mínimo, limite esgotado, expirado e inativo.</p>
            </div>
            <button type="button" @click="showCouponModal = true" class="inline-flex items-center gap-1.5 rounded bg-light-primary px-4 py-2 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container">
                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">add</span>
                <span>Novo Cupom</span>
            </button>
        </div>

        <?php if (empty($coupons)): ?>
            <?php require BASE_PATH . '/views/partials/todo_notice.php'; ?>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                <?php foreach ($coupons as $c):
                    $code = (string) ($c['code'] ?? '');
                    $isPercent = ($c['type'] ?? '') === 'percentage';
                    $valLabel = $isPercent ? ((float) ($c['value'] ?? 0)) . '% OFF' : Media::money((float) ($c['value'] ?? 0)) . ' OFF';
                    $active = !empty($c['active']);
                    $expiresAt = $c['expires_at'] ?? null;
                    $isExpired = !empty($expiresAt) && strtotime((string) $expiresAt) < time();
                    $maxUses = $c['max_uses'] ?? null;
                    $usedCount = (int) ($c['used_count'] ?? 0);
                    $isExhausted = $maxUses !== null && $usedCount >= (int) $maxUses;

                    [$badgeLabel, $badgeCls] = match (true) {
                        !$active => ['Inativo', 'border-light-outline-variant bg-light-surface-container text-light-on-surface-variant'],
                        $isExpired => ['Expirado', 'border-light-error/30 bg-light-error-container text-light-on-error-container'],
                        $isExhausted => ['Esgotado', 'border-warning/30 bg-warning-container text-on-warning-container'],
                        default => ['Válido', 'border-success/30 bg-success-container text-on-success-container'],
                    };
                ?>
                    <article class="flex flex-col justify-between gap-3 rounded-lg border border-dashed border-light-outline bg-light-surface-container-lowest p-4 transition-colors duration-state-change hover:border-light-primary">
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-title-md font-semibold tracking-wider text-light-secondary"><?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="rounded-sm border px-2 py-0.5 font-label text-label-sm <?= $badgeCls ?>"><?= $badgeLabel ?></span>
                            </div>
                            <div class="font-mono text-headline-md font-semibold text-light-on-surface"><?= htmlspecialchars($valLabel, ENT_QUOTES, 'UTF-8') ?></div>
                            <ul class="list-disc space-y-1 pl-5 text-body-md text-light-on-surface-variant">
                                <li>Pedido mínimo: <span class="font-mono"><?= Media::money((float) ($c['min_order_value'] ?? 0)) ?></span></li>
                                <li>Usos: <span class="font-mono"><?= $usedCount ?> / <?= $maxUses === null ? 'ilimitado' : (int) $maxUses ?></span></li>
                                <li>Validade: <span class="font-mono"><?= $expiresAt ? htmlspecialchars((string) $expiresAt, ENT_QUOTES, 'UTF-8') : 'Sem expiração' ?></span></li>
                            </ul>
                        </div>
                        <a href="/carrinho?coupon=<?= urlencode($code) ?>" class="inline-flex items-center justify-center rounded border border-light-outline-variant px-3.5 py-2 font-label text-label-sm text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low">Testar no carrinho →</a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- MODAL: NOVO CUPOM -->
    <div x-cloak x-show="showCouponModal" @keydown.escape.window="showCouponModal = false" class="fixed inset-0 z-50 grid place-items-center p-5" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-light-on-surface/40" @click="showCouponModal = false"></div>
        <div class="relative z-10 w-full max-w-lg rounded-lg border border-light-outline bg-light-surface-container-lowest p-6">
            <div class="mb-4 flex items-center justify-between border-b border-light-outline-variant pb-3">
                <h3 class="font-headline text-title-lg text-light-on-surface">Novo Cupom</h3>
                <button type="button" @click="showCouponModal = false" class="inline-flex h-8 w-8 items-center justify-center rounded border border-light-outline-variant hover:bg-light-surface-container-low">
                    <span class="material-symbols-outlined text-[17px]">close</span>
                </button>
            </div>
            <form method="POST" action="/admin/cupons" class="flex flex-col gap-3.5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block font-label text-label-lg">Código</label>
                        <input name="code" type="text" placeholder="PROMO15" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 font-mono text-mono-md uppercase focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </div>
                    <div>
                        <label class="mb-1 block font-label text-label-lg">Tipo</label>
                        <select name="type" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                            <option value="percentage">Percentual (%)</option>
                            <option value="fixed">Valor fixo (R$)</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block font-label text-label-lg">Valor do desconto</label>
                        <input name="value" type="number" step="0.01" min="0.01" placeholder="15" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 font-mono text-mono-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </div>
                    <div>
                        <label class="mb-1 block font-label text-label-lg">Pedido mínimo (R$)</label>
                        <input name="min_order_value" type="number" step="0.01" min="0" value="100" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 font-mono text-mono-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block font-label text-label-lg">Limite de usos (opcional)</label>
                        <input name="max_uses" type="number" step="1" min="1" placeholder="Ilimitado" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 font-mono text-mono-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </div>
                    <div>
                        <label class="mb-1 block font-label text-label-lg">Expira em (opcional)</label>
                        <input name="expires_at" type="datetime-local" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </div>
                </div>
                <div class="mt-2 flex justify-end gap-2 border-t border-light-outline-variant pt-3">
                    <button type="button" @click="showCouponModal = false" class="rounded border border-light-outline-variant px-4 py-2 font-label text-label-lg hover:bg-light-surface-container-low">Cancelar</button>
                    <button type="submit" class="rounded bg-light-primary px-5 py-2 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">Salvar Cupom</button>
                </div>
            </form>
        </div>
    </div>
</div>
