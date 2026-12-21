<?php
use Src\Core\Media;

/** @var array<string, mixed> $p */
/** @var int $lowStockThreshold */

$pId = (int) ($p['id'] ?? 0);
$pName = (string) ($p['name'] ?? 'Produto');
$pSku = (string) ($p['sku'] ?? '');
$pCat = (string) ($p['category'] ?? 'Geral');
$pDesc = (string) ($p['description'] ?? 'Equipamento selecionado NexStore com garantia oficial e nota fiscal.');
$pPrice = (float) ($p['price'] ?? 0);
$pStock = (int) ($p['stock'] ?? 0);
$pImg = Media::productImage($p);

[$stockLabel, $stockCls] = match (true) {
    $pStock <= 0 => ['Esgotado', 'text-light-error'],
    $pStock <= ($lowStockThreshold ?? 5) => ["Restam {$pStock} un.", 'text-warning'],
    default => ['Em estoque (' . $pStock . ')', 'text-success'],
};
?>
<article class="group flex h-full flex-col justify-between gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg transition-colors duration-state-change ease-state-change hover:border-light-outline">
    <div class="flex flex-col gap-2.5">
        <a href="/produtos/<?= $pId ?>" class="block overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-low">
            <img src="<?= htmlspecialchars($pImg, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($pName, ENT_QUOTES, 'UTF-8') ?>" loading="lazy" class="h-44 w-full object-cover transition-transform duration-150 group-hover:scale-[1.02]">
        </a>
        <div class="flex items-center justify-between gap-2">
            <span class="rounded-sm border border-light-outline-variant bg-light-surface-container-low px-2 py-0.5 font-label text-label-sm text-light-on-surface-variant"><?= htmlspecialchars($pCat, ENT_QUOTES, 'UTF-8') ?></span>
            <span class="font-mono text-mono-md uppercase text-light-on-surface-variant"><?= htmlspecialchars($pSku, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <h3 class="font-headline text-title-md text-light-on-surface">
            <a href="/produtos/<?= $pId ?>" class="transition-colors duration-state-change hover:text-light-secondary"><?= htmlspecialchars($pName, ENT_QUOTES, 'UTF-8') ?></a>
        </h3>
        <p class="line-clamp-2 text-body-md text-light-on-surface-variant"><?= htmlspecialchars($pDesc, ENT_QUOTES, 'UTF-8') ?></p>
    </div>

    <footer class="flex items-center justify-between gap-2 border-t border-light-outline-variant pt-3">
        <div class="flex flex-col gap-0.5">
            <span class="font-mono text-title-md font-semibold text-light-on-surface tabular-nums"><?= Media::money($pPrice) ?></span>
            <span class="font-label text-label-sm <?= $stockCls ?>"><?= htmlspecialchars($stockLabel, ENT_QUOTES, 'UTF-8') ?></span>
        </div>

        <form method="POST" action="/carrinho/adicionar">
            <input type="hidden" name="product_id" value="<?= $pId ?>">
            <input type="hidden" name="quantity" value="1">
            <button
                type="submit"
                <?= $pStock <= 0 ? 'disabled' : '' ?>
                class="inline-flex items-center justify-center gap-1.5 rounded bg-light-primary px-3.5 py-2 font-label text-label-lg text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary disabled:pointer-events-none disabled:opacity-45"
            >
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true"><?= $pStock <= 0 ? 'block' : 'add_shopping_cart' ?></span>
                <span><?= $pStock <= 0 ? 'Esgotado' : 'Adicionar' ?></span>
            </button>
        </form>
    </footer>
</article>
