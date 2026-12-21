<?php
use Src\Core\Media;

/** @var int $productId */
/** @var array<string, mixed>|null $product */
/** @var array<int, array<string, mixed>> $related */
/** @var string|null $todoHint */
/** @var int $lowStockThreshold */
?>
<nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2">
    <a href="/" class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-1.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low">
        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
        <span>Voltar para a Vitrine</span>
    </a>
    <span class="text-light-on-surface-variant" aria-hidden="true">/</span>
    <span class="font-body text-body-md text-light-on-surface-variant"><?= htmlspecialchars((string) ($product['category'] ?? 'Catálogo'), ENT_QUOTES, 'UTF-8') ?></span>
    <span class="text-light-on-surface-variant" aria-hidden="true">/</span>
    <span class="font-mono text-mono-md uppercase text-light-on-surface"><?= htmlspecialchars((string) ($product['sku'] ?? "#{$productId}"), ENT_QUOTES, 'UTF-8') ?></span>
</nav>

<section class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
    <?php if ($product === null): ?>
        <?php if (!empty($todoHint)): ?>
            <?php require BASE_PATH . '/views/partials/todo_notice.php'; ?>
        <?php else: ?>
            <div class="rounded-lg border border-dashed border-light-outline-variant bg-light-surface-container-low p-8 text-center text-light-on-surface-variant">
                <strong class="mb-1.5 block font-headline text-title-md text-light-on-surface">Produto não encontrado</strong>
                <p class="mb-4 text-body-md">O item solicitado não existe no catálogo.</p>
                <a href="/" class="inline-flex rounded bg-light-primary px-4 py-2 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">Voltar para a Vitrine</a>
            </div>
        <?php endif; ?>
    <?php else:
        $stock = (int) ($product['stock'] ?? 0);
        $active = !empty($product['active']);
        $canBuy = $active && $stock > 0;
        $specs = Media::productSpecs($product);
        [$badgeLabel, $badgeCls] = match (true) {
            $stock <= 0 => ['Esgotado', 'border-light-error/30 bg-light-error-container text-light-on-error-container'],
            $stock <= $lowStockThreshold => ["Restam {$stock} un.", 'border-warning/30 bg-warning-container text-on-warning-container'],
            default => ['Em estoque (' . $stock . ')', 'border-success/30 bg-success-container text-on-success-container'],
        };
    ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                <div class="overflow-hidden rounded-lg border border-light-outline-variant bg-light-surface-container-low">
                    <img src="<?= htmlspecialchars(Media::productImage($product), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8') ?>" class="h-96 w-full object-cover">
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-gutter-md">
                    <?php foreach ($specs as [$label, $val]): ?>
                        <div class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-gutter-md">
                            <span class="block font-label text-label-sm text-light-on-surface-variant"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="font-label text-label-lg text-light-on-surface"><?= htmlspecialchars($val, ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="lg:col-span-6 flex flex-col justify-between gap-gutter-lg">
                <div class="flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-sm border border-light-outline-variant bg-light-surface-container-low px-2.5 py-0.5 font-label text-label-sm text-light-on-surface-variant"><?= htmlspecialchars((string) $product['category'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="font-mono text-mono-md uppercase text-light-on-surface-variant">SKU: <?= htmlspecialchars((string) $product['sku'], ENT_QUOTES, 'UTF-8') ?></span>
                            <?php if (!$active): ?>
                                <span class="rounded-sm border border-light-outline-variant bg-light-surface-container px-2.5 py-0.5 font-label text-label-sm text-light-on-surface-variant">Inativo</span>
                            <?php endif; ?>
                        </div>
                        <span class="inline-flex items-center rounded-sm border px-2.5 py-0.5 font-label text-label-sm <?= $badgeCls ?>"><?= htmlspecialchars($badgeLabel, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>

                    <h1 class="font-headline text-headline-lg text-light-on-surface"><?= htmlspecialchars((string) $product['name'], ENT_QUOTES, 'UTF-8') ?></h1>
                    <div class="font-mono text-2xl font-semibold text-light-on-surface tabular-nums"><?= Media::money((float) $product['price']) ?></div>
                    <p class="font-body text-body-lg leading-relaxed text-light-on-surface-variant">
                        <?= htmlspecialchars((string) ($product['description'] ?? 'Produto disponível no catálogo NexStore com garantia oficial.'), ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>

                <form x-data="{ qty: 1, max: <?= max(1, $stock) ?> }" method="POST" action="/carrinho/adicionar" class="flex flex-col gap-3.5 rounded-lg border border-light-outline-variant bg-light-surface-container-low p-gutter-lg">
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <input type="hidden" name="quantity" :value="qty">

                    <div class="flex flex-wrap items-center gap-3">
                        <span class="font-label text-label-lg text-light-on-surface">Quantidade:</span>
                        <div class="inline-flex items-center gap-1 rounded border border-light-outline-variant bg-light-surface-container-lowest p-1">
                            <button type="button" @click="qty = Math.max(1, qty - 1)" class="inline-flex h-7 w-7 items-center justify-center rounded-sm text-light-on-surface hover:bg-light-surface-container-low" aria-label="Diminuir">
                                <span class="material-symbols-outlined text-[16px]">remove</span>
                            </button>
                            <span class="w-8 text-center font-mono text-mono-md font-semibold tabular-nums" x-text="qty">1</span>
                            <button type="button" @click="qty = Math.min(max, qty + 1)" class="inline-flex h-7 w-7 items-center justify-center rounded-sm text-light-on-surface hover:bg-light-surface-container-low" aria-label="Aumentar">
                                <span class="material-symbols-outlined text-[16px]">add</span>
                            </button>
                        </div>
                        <span class="font-mono text-mono-md text-light-on-surface-variant"><?= $stock ?> disponível(is)</span>
                    </div>

                    <div class="flex flex-wrap gap-2.5">
                        <button type="submit" name="redirect_to" value="/carrinho" <?= !$canBuy ? 'disabled' : '' ?> class="inline-flex flex-1 items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface disabled:pointer-events-none disabled:opacity-45">
                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">add_shopping_cart</span>
                            <span>Adicionar ao carrinho</span>
                        </button>
                        <button type="submit" name="redirect_to" value="/checkout" <?= !$canBuy ? 'disabled' : '' ?> class="inline-flex flex-1 items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container disabled:pointer-events-none disabled:opacity-45">
                            <span>Comprar agora</span>
                            <span class="material-symbols-outlined text-[17px]" aria-hidden="true">arrow_forward</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php if (!empty($related)): ?>
<section class="flex flex-col gap-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
    <div>
        <h2 class="font-headline text-title-lg text-light-on-surface">Produtos relacionados</h2>
        <p class="font-body text-body-md text-light-on-surface-variant">Outros itens recomendados para o seu setup.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
        <?php foreach ($related as $p): ?>
            <?php require BASE_PATH . '/views/partials/product_card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
