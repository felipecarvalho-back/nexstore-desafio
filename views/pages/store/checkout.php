<?php
use Src\Core\Media;

/** @var array<int, array<string, mixed>> $cartItems */
/** @var array<string, mixed>|null $coupon */
/** @var array{subtotal: float, discount: float, total: float} $totals */

$totalQty = 0;
foreach ($cartItems as $ci) {
    $totalQty += (int) ($ci['quantity'] ?? 0);
}
$couponCode = (string) ($coupon['code'] ?? '');
?>
<div class="flex flex-wrap items-end justify-between gap-gutter-md">
    <div class="flex flex-col items-start gap-1.5">
        <span class="inline-flex items-center gap-1 rounded-sm border border-success/30 bg-success-container px-2.5 py-0.5 font-label text-label-sm text-on-success-container">
            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">lock</span>
            <span>Checkout transacional</span>
        </span>
        <h1 class="font-headline text-headline-lg text-light-on-surface">Finalizar pedido</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Envia <code>POST /checkout</code> para processar o pedido em transação PDO única.</p>
    </div>
    <a href="/carrinho" class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low">
        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
        <span>Voltar para o carrinho</span>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 items-start gap-gutter-xl">
    <section aria-label="Dados do comprador" class="lg:col-span-7 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
        <div class="mb-5">
            <h2 class="font-headline text-headline-md text-light-on-surface">Dados do comprador</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Identificação para emissão do comprovante.</p>
        </div>

        <form method="POST" action="/checkout" x-data="liveCoupon(<?= htmlspecialchars(json_encode($couponCode), ENT_QUOTES, 'UTF-8') ?>, <?= (float) $totals['subtotal'] ?>)" class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-1.5">
                <label for="customerName" class="font-label text-label-lg text-light-on-surface">Nome completo</label>
                <input type="text" id="customerName" name="customer_name" value="<?= htmlspecialchars((string) ($authUser['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="Ex.: Marina Costa" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-lg text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="customerEmail" class="font-label text-label-lg text-light-on-surface">E-mail para comprovante</label>
                <input type="email" id="customerEmail" name="customer_email" value="<?= htmlspecialchars((string) ($authUser['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" placeholder="marina.costa@nexstore.com.br" required class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-lg text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            </div>

            <div class="flex flex-col gap-2 border-t border-light-outline-variant pt-4">
                <label for="checkoutCouponInput" class="font-label text-label-lg text-light-on-surface">Cupom de desconto (opcional)</label>
                <div class="flex items-center gap-2">
                    <input type="text" id="checkoutCouponInput" name="coupon_code" x-model="code" placeholder="Ex.: BEMVINDO10" class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-mono text-mono-md uppercase text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    <button type="button" @click="previewCoupon()" class="shrink-0 rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low">Validar API</button>
                </div>
                <div
                    x-cloak
                    x-show="feedback.message"
                    class="rounded border px-3 py-2 text-label-sm font-medium"
                    :class="feedback.ok ? 'border-success/30 bg-success-container text-on-success-container' : 'border-light-error/30 bg-light-error-container text-light-on-error-container'"
                    x-text="feedback.message"
                ></div>
            </div>

            <div class="flex items-start gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md">
                <span class="material-symbols-outlined text-[18px] text-light-secondary shrink-0" aria-hidden="true">verified_user</span>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Ao confirmar, os preços, descontos e disponibilidade em estoque são validados no servidor a partir de <code>$_SESSION['cart']</code> e do MySQL com <code>SELECT ... FOR UPDATE</code>.
                </p>
            </div>

            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded bg-light-primary px-6 py-3 font-label text-label-lg text-light-on-primary tabular-nums transition-colors duration-state-change hover:bg-light-primary-container">
                <span class="material-symbols-outlined text-[17px]" aria-hidden="true">check_circle</span>
                <span>Confirmar pedido • <span class="font-mono"><?= Media::money($totals['total']) ?></span></span>
            </button>
        </form>
    </section>

    <aside aria-label="Resumo dos itens" class="lg:col-span-5 lg:sticky lg:top-24 flex flex-col gap-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
        <div class="flex items-center justify-between">
            <h2 class="font-headline text-headline-md text-light-on-surface">Resumo dos itens</h2>
            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums"><?= $totalQty ?> item(ns)</span>
        </div>

        <?php if (empty($cartItems)): ?>
            <div class="rounded-md border border-dashed border-light-outline-variant bg-light-surface-container-low p-5 text-center text-body-md text-light-on-surface-variant">
                Nenhum item em <code>$_SESSION['cart']</code> ainda.
            </div>
        <?php else: ?>
            <div class="flex flex-col divide-y divide-light-outline-variant">
                <?php foreach ($cartItems as $i):
                    $iPrice = (float) ($i['price'] ?? 0);
                    $iQty = (int) ($i['quantity'] ?? 1);
                ?>
                    <div class="flex items-center justify-between gap-gutter-md py-3 first:pt-0 last:pb-0">
                        <div class="flex items-center gap-3">
                            <img src="<?= htmlspecialchars(Media::productImage($i), ENT_QUOTES, 'UTF-8') ?>" alt="" class="h-12 w-12 shrink-0 rounded border border-light-outline-variant object-cover bg-light-surface-container-low">
                            <div>
                                <strong class="block text-body-md font-medium text-light-on-surface"><?= htmlspecialchars((string) ($i['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong>
                                <span class="font-mono text-mono-md text-light-on-surface-variant"><?= $iQty ?>× <?= Media::money($iPrice) ?></span>
                            </div>
                        </div>
                        <strong class="font-mono text-mono-md font-semibold text-light-on-surface tabular-nums"><?= Media::money($iPrice * $iQty) ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <dl class="flex flex-col gap-2.5 rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-lg">
            <div class="flex items-center justify-between text-body-md text-light-on-surface-variant">
                <dt>Subtotal</dt>
                <dd class="font-mono font-medium text-light-on-surface tabular-nums"><?= Media::money($totals['subtotal']) ?></dd>
            </div>
            <div class="flex items-center justify-between text-body-md text-light-on-surface-variant">
                <dt>Desconto</dt>
                <dd class="font-mono font-medium text-success tabular-nums">- <?= Media::money($totals['discount']) ?></dd>
            </div>
            <div class="flex items-center justify-between border-t border-light-outline-variant pt-2.5">
                <dt class="font-headline text-title-md text-light-on-surface">Total a pagar</dt>
                <dd class="font-mono text-title-lg font-semibold text-light-on-surface tabular-nums"><?= Media::money($totals['total']) ?></dd>
            </div>
        </dl>
    </aside>
</div>
