<?php
/** @var array<int, array<string, mixed>> $products */
/** @var array<int, string> $categories */
/** @var array{search: string, category: string, in_stock: bool, sort: string} $filters */
/** @var string|null $todoHint */
/** @var int $lowStockThreshold */

$buildFilterUrl = static function (array $overrides) use ($filters): string {
    $merged = array_merge($filters, $overrides);
    $query = [];
    if ($merged['search'] !== '') {
        $query['search'] = $merged['search'];
    }
    if ($merged['category'] !== '') {
        $query['category'] = $merged['category'];
    }
    if (!empty($merged['in_stock'])) {
        $query['in_stock'] = '1';
    }
    if ($merged['sort'] !== '' && $merged['sort'] !== 'newest') {
        $query['sort'] = $merged['sort'];
    }
    return '/' . ($query !== [] ? '?' . http_build_query($query) : '') . '#catalogo';
};

$chipClass = static fn (bool $active): string => $active
    ? 'inline-flex items-center gap-1.5 rounded border border-light-primary bg-light-primary px-3.5 py-1.5 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container'
    : 'inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-1.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low';
?>
<section aria-label="Destaque promocional" class="grid grid-cols-1 lg:grid-cols-12 items-center gap-gutter-xl rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl">
    <div class="lg:col-span-6 flex flex-col items-start gap-gutter-lg">
        <span class="inline-flex items-center gap-1.5 rounded-sm border border-light-secondary/20 bg-light-secondary-container px-2.5 py-1 text-light-on-secondary-container">
            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">local_offer</span>
            <span class="font-mono text-mono-md">BEMVINDO10 • 10% OFF acima de R$ 100</span>
        </span>

        <h1 class="font-headline text-display-lg-mobile sm:text-display-lg text-light-on-surface text-balance">
            Hardware e periféricos de precisão para o seu setup.
        </h1>

        <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose">
            Teclados mecânicos, monitores ultrawide e estações Thunderbolt renderizados via MVC no servidor com busca instantânea em tempo real.
        </p>

        <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
            <a href="#catalogo" class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container">
                <span>Explorar catálogo</span>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_downward</span>
            </a>

            <a href="<?= htmlspecialchars($buildFilterUrl(['in_stock' => true]), ENT_QUOTES, 'UTF-8') ?>" class="inline-flex items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low">
                <span>Ver itens em estoque</span>
            </a>
        </div>
    </div>

    <div class="lg:col-span-6">
        <div class="overflow-hidden rounded-lg border border-light-outline-variant bg-light-surface-container-low">
            <img src="/assets/images/hero_desk_setup.jpg" alt="Setup minimalista com teclado mecânico, monitor ultrawide e luminária de mesa" class="h-72 w-full object-cover">
        </div>
        <div class="mt-gutter-md flex flex-wrap items-center justify-between gap-gutter-md rounded-md border border-light-outline-variant bg-light-surface-container-low px-gutter-lg py-gutter-md">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px] text-light-secondary" aria-hidden="true">verified</span>
                <span class="font-body text-body-md text-light-on-surface">Garantia oficial e nota fiscal</span>
            </div>
            <span class="font-mono text-mono-md text-light-on-surface tabular-nums"><?= count($products) ?> SKU(s) exibido(s)</span>
        </div>
    </div>
</section>

<!-- Barra de Filtros MVC + Live Search API (/api/products/search) -->
<section id="catalogo" aria-label="Filtros do catálogo" class="flex flex-col gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg">
    <form method="GET" action="/#catalogo" class="flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-md">
        <?php if ($filters['category'] !== ''): ?>
            <input type="hidden" name="category" value="<?= htmlspecialchars($filters['category'], ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>

        <!-- Live Search (consome GET /api/products/search em tempo real + submit GET tradicional) -->
        <div
            x-data="liveSearch(<?= htmlspecialchars(json_encode($filters['search']), ENT_QUOTES, 'UTF-8') ?>)"
            @click.outside="open = false"
            class="relative w-full max-w-md"
        >
            <div class="flex w-full items-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1 focus-within:border-light-primary focus-within:ring-1 focus-within:ring-light-primary">
                <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant" aria-hidden="true">search</span>
                <input
                    type="search"
                    name="search"
                    x-model="query"
                    @input.debounce.250ms="searchNow()"
                    @focus="if (query.trim().length >= 2) open = true"
                    placeholder="Buscar por nome ou SKU (ex: PER-001)..."
                    aria-label="Buscar produtos por nome ou SKU"
                    class="w-full border-0 bg-transparent p-1 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:ring-0"
                >
                <button type="submit" aria-label="Filtrar página" class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded bg-light-primary text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container">
                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_forward</span>
                </button>
            </div>

            <!-- Dropdown de resultados em tempo real -->
            <div
                x-cloak
                x-show="open"
                class="absolute left-0 right-0 top-full z-30 mt-1.5 overflow-hidden rounded-lg border border-light-outline bg-light-surface-container-lowest"
            >
                <div class="flex items-center justify-between border-b border-light-outline-variant bg-light-surface-container-low px-3.5 py-2 text-label-sm text-light-on-surface-variant">
                    <span class="inline-flex items-center gap-1.5 font-medium text-light-secondary">
                        <span class="material-symbols-outlined text-[15px]">bolt</span>
                        <span>Busca em tempo real</span>
                    </span>
                    <code class="text-[11px]">GET /api/products/search</code>
                </div>

                <template x-if="loading">
                    <div class="p-4 text-center text-body-md text-light-on-surface-variant">Consultando API...</div>
                </template>

                <template x-if="!loading && apiPending">
                    <div class="p-4 text-body-md text-light-on-surface-variant">
                        <strong class="block text-light-on-surface">Endpoint 501 (ainda não implementado)</strong>
                        <span>Implemente <code>GET /api/products/search?q=...</code> para busca instantânea ou pressione <strong>Enter</strong> para filtrar via MVC.</span>
                    </div>
                </template>

                <template x-if="!loading && !apiPending && results.length === 0">
                    <div class="p-4 text-center text-body-md text-light-on-surface-variant">Nenhum produto encontrado para "<span x-text="query"></span>".</div>
                </template>

                <div x-show="!loading && !apiPending && results.length > 0" class="divide-y divide-light-outline-variant max-h-80 overflow-y-auto">
                    <template x-for="item in results" :key="item.id">
                        <a :href="`/produtos/${item.id}`" class="flex items-center justify-between gap-3 px-3.5 py-2.5 transition-colors duration-state-change hover:bg-light-surface-container-low">
                            <div class="flex items-center gap-3 min-w-0">
                                <img :src="item.image_url || '/assets/images/prod_keyboard.jpg'" alt="" class="h-10 w-10 shrink-0 rounded border border-light-outline-variant object-cover">
                                <div class="min-w-0">
                                    <strong class="block truncate text-body-md text-light-on-surface" x-text="item.name"></strong>
                                    <span class="font-mono text-mono-md text-light-on-surface-variant" x-text="`${item.sku} • ${item.stock} un.`"></span>
                                </div>
                            </div>
                            <span class="shrink-0 font-mono text-mono-md font-semibold text-light-on-surface tabular-nums" x-text="formatMoney(item.price)"></span>
                        </a>
                    </template>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <select name="sort" onchange="this.form.submit()" aria-label="Ordenar produtos" class="rounded border border-light-outline-variant bg-light-surface-container-lowest py-1.5 pl-3 pr-8 font-label text-label-lg text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Mais recentes</option>
                <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>>Menor preço</option>
                <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>>Maior preço</option>
                <option value="name_asc" <?= $filters['sort'] === 'name_asc' ? 'selected' : '' ?>>Nome (A–Z)</option>
            </select>

            <label class="inline-flex cursor-pointer select-none items-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-1.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low">
                <input type="checkbox" name="in_stock" value="1" <?= $filters['in_stock'] ? 'checked' : '' ?> onchange="this.form.submit()" class="h-4 w-4 rounded-sm border-light-outline-variant text-light-primary focus:ring-light-primary/20">
                <span class="material-symbols-outlined text-[16px] text-success" aria-hidden="true">check_circle</span>
                <span>Apenas em estoque</span>
            </label>

            <?php if ($filters['search'] !== '' || $filters['category'] !== '' || $filters['in_stock'] || $filters['sort'] !== 'newest'): ?>
                <a href="/#catalogo" class="inline-flex items-center gap-1 rounded border border-light-outline-variant px-3 py-1.5 font-label text-label-sm text-light-on-surface-variant transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low">
                    <span class="material-symbols-outlined text-[15px]">filter_alt_off</span>
                    <span>Limpar filtros</span>
                </a>
            <?php endif; ?>
        </div>
    </form>

    <div class="flex flex-wrap items-center justify-between gap-gutter-md border-t border-light-outline-variant pt-gutter-md">
        <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filtrar por categoria">
            <a href="<?= htmlspecialchars($buildFilterUrl(['category' => '']), ENT_QUOTES, 'UTF-8') ?>" class="<?= $chipClass($filters['category'] === '') ?>">Todas</a>
            <?php foreach ($categories as $cat): ?>
                <a href="<?= htmlspecialchars($buildFilterUrl(['category' => $cat]), ENT_QUOTES, 'UTF-8') ?>" class="<?= $chipClass($filters['category'] === $cat) ?>">
                    <?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </div>
        <span class="font-mono text-mono-md text-light-on-surface-variant tabular-nums"><?= count($products) ?> produto(s)</span>
    </div>
</section>

<section aria-label="Produtos em destaque">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
        <?php if (empty($products)): ?>
            <?php if (!empty($todoHint)): ?>
                <?php require BASE_PATH . '/views/partials/todo_notice.php'; ?>
            <?php else: ?>
                <div class="col-span-full rounded-lg border border-dashed border-light-outline-variant bg-light-surface-container-low p-8 text-center text-light-on-surface-variant">
                    <strong class="mb-1.5 block font-headline text-title-md text-light-on-surface">Nenhum produto encontrado</strong>
                    <p class="text-body-md">Tente ajustar os filtros de busca ou categoria.</p>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <?php foreach ($products as $p): ?>
                <?php require BASE_PATH . '/views/partials/product_card.php'; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
