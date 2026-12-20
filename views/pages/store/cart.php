<?php
use App\Core\Media;

/** @var array<int, array<string, mixed>> $cartItems */
/** @var array<string, mixed>|null $coupon */
/** @var string $prefillCoupon */
/** @var array{subtotal: float, discount: float, total: float} $totals */
/** @var string|null $todoHint */

$totalQty = 0;
foreach ($cartItems as $ci) {
    $totalQty += (int) ($ci['quantity'] ?? 0);
}
?>
<div class="flex flex-wrap items-end justify-between gap-gutter-md">
    <div class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Carrinho de compras</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">
            <?= $totalQty ?> <?= $totalQty === 1 ? 'item selecionado' : 'itens selecionados' ?> na sessão PHP (<code>$_SESSION['cart']</code>)
        </p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="/" class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
            <span>Continuar comprando</span>
        </a>
        <?php if (!empty($cartItems)): ?>
            <form method="POST" action="/carrinho/limpar">
                <button type="submit" class="inline-flex items-center gap-1.5 rounded border border-light-error/35 bg-light-surface-container-lowest px-3.5 py-2 font-label text-label-sm text-light-error transition-colors duration-state-change hover:bg-light-error-container hover:text-light-on-error-container">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete_sweep</span>
                    <span>Limpar</span>
                </button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 items-start gap-gutter-xl">
    <section aria-label="Itens do carrinho" class="lg:col-span-8 flex flex-col gap-gutter-md">
        <?php if (empty($cartItems)): ?>
            <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl flex flex-col gap-4">
                <div class="rounded-lg border border-dashed border-light-outline-variant bg-light-surface-container-low p-8 text-center text-light-on-surface-variant">
                    <strong class="mb-1.5 block font-headline text-title-md text-light-on-surface">Seu carrinho está vazio</strong>
                    <p class="mb-4 text-body-md">Adicione produtos na vitrine via formulário MVC (<code>POST /carrinho/adicionar</code>).</p>
                    <a href="/" class="inline-flex rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">Explorar catálogo</a>
                </div>
                <?php require BASE_PATH . '/views/partials/todo_notice.php'; ?>
            </div>
        <?php else: ?>
            <?php foreach ($cartItems as $item):
                $pId = (int) ($item['product_id'] ?? 0);
                $qty = (int) ($item['quantity'] ?? 1);
                $price = (float) ($item['price'] ?? 0);
                $stock = (int) ($item['stock'] ?? 0);
            ?>
                <article class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg transition-colors duration-state-change hover:border-light-outline">
                    <div class="flex items-center gap-gutter-lg">
                        <a href="/produtos/<?= $pId ?>" class="h-20 w-20 shrink-0 overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-low">
                            <img src="<?= htmlspecialchars(Media::productImage($item), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) ($item['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="h-full w-full object-cover">
                        </a>
                        <div class="flex flex-col gap-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-sm border border-light-outline-variant bg-light-surface-container-low px-2 py-0.5 font-label text-label-sm text-light-on-surface-variant"><?= htmlspecialchars((string) ($item['category'] ?? 'Produto'), ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="font-mono text-mono-md uppercase text-light-on-surface-variant"><?= htmlspecialchars((string) ($item['sku'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                            <a href="/produtos/<?= $pId ?>" class="font-headline text-title-md text-light-on-surface hover:text-light-secondary"><?= htmlspecialchars((string) ($item['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></a>
                            <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">Unitário: <?= Media::money($price) ?> • <?= $stock ?> disp.</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between sm:justify-end gap-gutter-lg">
                        <div class="inline-flex items-center gap-1 rounded border border-light-outline-variant bg-light-surface-container-low p-1">
                            <form method="POST" action="/carrinho/atualizar">
                                <input type="hidden" name="product_id" value="<?= $pId ?>">
                                <input type="hidden" name="quantity" value="<?= max(0, $qty - 1) ?>">
                                <button type="submit" class="inline-flex h-7 w-7 items-center justify-center rounded-sm bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container" aria-label="Diminuir">
                                    <span class="material-symbols-outlined text-[16px]">remove</span>
                                </button>
                            </form>
                            <span class="w-7 text-center font-mono text-mono-md font-semibold tabular-nums"><?= $qty ?></span>
                            <form method="POST" action="/carrinho/atualizar">
                                <input type="hidden" name="product_id" value="<?= $pId ?>">
                                <input type="hidden" name="quantity" value="<?= $qty + 1 ?>">
                                <button type="submit" class="inline-flex h-7 w-7 items-center justify-center rounded-sm bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container" aria-label="Aumentar">
                                    <span class="material-symbols-outlined text-[16px]">add</span>
                                </button>
                            </form>
                        </div>

                        <span class="w-28 text-right font-mono text-title-md font-semibold text-light-on-surface tabular-nums"><?= Media::money($price * $qty) ?></span>

                        <form method="POST" action="/carrinho/remover">
                            <input type="hidden" name="product_id" value="<?= $pId ?>">
                            <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded border border-transparent text-light-on-surface-variant transition-colors duration-state-change hover:border-light-error/30 hover:bg-light-error-container hover:text-light-on-error-container" aria-label="Remover item">
                                <span class="material-symbols-outlined text-[18px]">delete</span>
                            </button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <aside
        x-data="liveCoupon(<?= htmlspecialchars(json_encode($prefillCoupon), ENT_QUOTES, 'UTF-8') ?>, <?= (float) $totals['subtotal'] ?>)"
        aria-label="Resumo do pedido"
        class="lg:col-span-4 lg:sticky lg:top-24 flex flex-col gap-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl"
    >
        <div>
            <h2 class="font-headline text-title-lg text-light-on-surface">Resumo do pedido</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Aplique na sessão ou simule via API em tempo real.</p>
        </div>

        <form method="POST" action="/carrinho/cupom" class="flex flex-col gap-2">
            <label for="couponInput" class="font-label text-label-lg text-light-on-surface">Cupom de desconto</label>
            <div class="flex items-center gap-2">
                <input type="text" id="couponInput" name="coupon_code" x-model="code" placeholder="Ex.: BEMVINDO10" class="w-full rounded border border-light-outline-variant bg-light-surface px-3 py-2 font-mono text-mono-md uppercase text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                <button type="submit" class="shrink-0 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low">Aplicar</button>
            </div>
            <button type="button" @click="previewCoupon()" class="inline-flex items-center gap-1 self-start font-label text-label-sm text-light-secondary hover:underline">
                <span class="material-symbols-outlined text-[15px]">bolt</span>
                <span>Simular desconto em tempo real (POST /api/coupons/validate)</span>
            </button>

            <div
                x-cloak
                x-show="feedback.message"
                class="rounded border px-3 py-2 text-label-sm font-medium"
                :class="feedback.ok ? 'border-success/30 bg-success-container text-on-success-container' : 'border-light-error/30 bg-light-error-container text-light-on-error-container'"
                x-text="feedback.message"
            ></div>
        </form>

        <?php if (!empty($coupon['code'])): ?>
            <div class="flex items-center justify-between rounded border border-light-outline-variant bg-light-surface-container-low px-3 py-1.5">
                <span class="font-mono text-mono-md text-light-on-surface">Cupom ativo: <?= htmlspecialchars((string) $coupon['code'], ENT_QUOTES, 'UTF-8') ?></span>
                <form method="POST" action="/carrinho/cupom/remover">
                    <button type="submit" class="inline-flex items-center rounded-sm text-light-on-surface-variant hover:text-light-error" aria-label="Remover cupom">
                        <span class="material-symbols-outlined text-[16px]">close</span>
                    </button>
                </form>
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
                <dt class="font-headline text-title-md text-light-on-surface">Total estimado</dt>
                <dd class="font-mono text-title-lg font-semibold text-light-on-surface tabular-nums"><?= Media::money($totals['total']) ?></dd>
            </div>
        </dl>

        <a
            href="/checkout"
            class="inline-flex w-full items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container <?= empty($cartItems) ? 'opacity-45 pointer-events-none' : '' ?>"
        >
            <span>Finalizar pedido</span>
            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_forward</span>
        </a>
    </aside>
</div>
