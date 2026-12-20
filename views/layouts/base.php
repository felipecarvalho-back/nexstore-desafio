<?php
/** @var string $pageTitle */
/** @var string $activeNav */
/** @var string $pageKey */
/** @var int $lowStockThreshold */
/** @var string $content */
/** @var int|null $productId */
/** @var int|null $orderId */

$navClass = static fn (bool $active): string => $active
    ? 'rounded-full bg-light-surface-container-low px-4 py-1.5 font-label text-label-lg text-light-primary'
    : 'rounded-full px-4 py-1.5 font-label text-label-lg text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low hover:text-light-on-surface';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        globalThis.tailwind = globalThis.tailwind || {};
        globalThis.tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'success': '#15803D',
                        'on-success': '#FFFFFF',
                        'success-container': '#DCFCE7',
                        'on-success-container': '#14532D',
                        'warning': '#B45309',
                        'on-warning': '#FFFFFF',
                        'warning-container': '#FEF3C7',
                        'on-warning-container': '#78350F',
                        'light-primary': '#0037B0',
                        'light-on-primary': '#FFFFFF',
                        'light-primary-container': '#1D4ED8',
                        'light-on-primary-container': '#CAD3FF',
                        'light-secondary': '#A73A00',
                        'light-on-secondary': '#FFFFFF',
                        'light-secondary-container': '#FD651E',
                        'light-on-secondary-container': '#571A00',
                        'light-error': '#BA1A1A',
                        'light-on-error': '#FFFFFF',
                        'light-error-container': '#FFDAD6',
                        'light-on-error-container': '#93000A',
                        'light-background': '#FAF8FF',
                        'light-on-background': '#1A1B23',
                        'light-surface': '#FAF8FF',
                        'light-surface-container-lowest': '#FFFFFF',
                        'light-surface-container-low': '#F3F2FE',
                        'light-surface-container': '#EDEDF9',
                        'light-surface-container-high': '#E8E7F3',
                        'light-surface-container-highest': '#E2E1ED',
                        'light-on-surface': '#1A1B23',
                        'light-on-surface-variant': '#434655',
                        'light-outline': '#747686',
                        'light-outline-variant': '#C4C5D7',
                    },
                    borderRadius: {
                        'sm': '6px',
                        'DEFAULT': '12px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '24px',
                        'full': '9999px',
                    },
                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '12px',
                        'gutter-lg': '16px',
                        'gutter-xl': '24px',
                        'section': '32px',
                        'page-margin': '24px',
                    },
                    fontFamily: {
                        'display': ['"Space Grotesk"', 'sans-serif'],
                        'headline': ['"Space Grotesk"', 'sans-serif'],
                        'title': ['"Geist"', 'sans-serif'],
                        'body': ['"Geist"', 'sans-serif'],
                        'label': ['"Geist"', 'sans-serif'],
                        'mono': ['"Geist Mono"', 'monospace'],
                    },
                    fontSize: {
                        'display-lg': ['44px', { lineHeight: '50px', letterSpacing: '-0.75px', fontWeight: '700' }],
                        'headline-lg': ['32px', { lineHeight: '38px', letterSpacing: '-0.5px', fontWeight: '700' }],
                        'headline-md': ['24px', { lineHeight: '30px', letterSpacing: '-0.25px', fontWeight: '600' }],
                        'title-lg': ['20px', { lineHeight: '26px', letterSpacing: '-0.15px', fontWeight: '600' }],
                        'title-md': ['16px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '600' }],
                        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
                        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
                        'label-lg': ['14px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '600' }],
                        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '500' }],
                        'mono-md': ['13px', { lineHeight: '18px', letterSpacing: '0.2px', fontWeight: '500' }],
                    },
                    transitionDuration: {
                        'state-change': '120ms',
                    },
                    transitionTimingFunction: {
                        'state-change': 'ease-out',
                    },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body
    class="min-h-screen flex flex-col bg-light-surface text-light-on-surface font-body antialiased"
    data-page="<?= htmlspecialchars($pageKey, ENT_QUOTES, 'UTF-8') ?>"
    data-low-stock-threshold="<?= (int) $lowStockThreshold ?>"
    <?php if (isset($productId)): ?>data-product-id="<?= (int) $productId ?>"<?php endif; ?>
    <?php if (isset($orderId)): ?>data-order-id="<?= (int) $orderId ?>"<?php endif; ?>
>
    <header class="sticky top-0 z-40 border-b border-light-outline-variant bg-light-surface-container-lowest">
        <div class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-between gap-gutter-lg px-page-margin py-gutter-md">
            <div class="flex flex-wrap items-center gap-gutter-xl">
                <a href="/" class="flex items-center gap-2.5 rounded-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-md bg-light-primary text-light-on-primary" aria-hidden="true">
                        <span class="material-symbols-outlined text-[20px]">storefront</span>
                    </span>
                    <span class="font-headline text-title-lg text-light-on-surface">NexStore</span>
                </a>

                <nav class="flex flex-wrap items-center gap-1" aria-label="Navegação principal">
                    <a href="/" class="<?= $navClass($activeNav === 'home') ?>">Vitrine</a>
                    <a href="/pedidos" class="<?= $navClass($activeNav === 'orders') ?>">Pedidos</a>
                    <a href="/admin/produtos" class="<?= $navClass($activeNav === 'admin-products') ?>">Admin Produtos</a>
                    <a href="/admin/cupons" class="<?= $navClass($activeNav === 'admin-coupons') ?>">Admin Cupons</a>
                </nav>
            </div>

            <div class="flex items-center gap-gutter-md">
                <button type="button" id="healthBadge" class="inline-flex items-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-low px-3.5 py-1.5 font-label text-label-sm text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:border-light-primary hover:text-light-on-surface" title="Clique para verificar saúde da API e do MySQL">
                    <span id="healthBadgeDot" class="h-2 w-2 rounded-full bg-light-outline"></span>
                    <span id="healthBadgeText">API...</span>
                </button>

                <a href="/carrinho" class="inline-flex items-center justify-center gap-2 rounded-full bg-light-primary px-4 py-2 text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">shopping_cart</span>
                    <span class="font-label text-label-lg">Carrinho</span>
                    <span id="headerCartCount" class="inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-light-secondary px-1.5 font-label text-label-sm text-light-on-secondary tabular-nums">0</span>
                </a>
            </div>
        </div>
    </header>

    <div class="mx-auto flex w-full max-w-7xl flex-col gap-2.5 px-page-margin pt-3.5">
        <section id="envBanner" class="hidden flex-wrap items-center justify-between gap-gutter-md rounded-md border px-4 py-3 text-body-md" role="status">
            <div class="flex flex-wrap items-center gap-2">
                <strong id="envBannerTitle" class="font-semibold">Aviso</strong>
                <span id="envBannerMessage"></span>
            </div>
        </section>

        <section class="flex flex-wrap items-center justify-between gap-2.5 rounded-md border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 text-label-sm" aria-label="Inspector da última chamada HTTP">
            <div class="flex items-center gap-2">
                <span class="text-light-on-surface-variant">Última chamada</span>
                <span id="httpMethod" class="rounded-sm bg-light-surface-container-low px-2 py-0.5 font-mono font-semibold text-light-primary">—</span>
                <code id="httpUrl" class="border-0 bg-transparent p-0 font-mono text-light-on-surface">Aguardando requisição...</code>
            </div>
            <div class="flex items-center gap-2">
                <span id="httpStatus" class="rounded-full bg-light-surface-container px-2.5 py-0.5 font-mono font-semibold text-light-on-surface-variant">—</span>
                <span id="httpTime" class="font-mono text-light-on-surface-variant">0 ms</span>
            </div>
        </section>
    </div>

    <main class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-section px-page-margin py-section pb-20">
        <?= $content ?>
    </main>

    <footer class="border-t border-light-outline-variant bg-light-surface-container-lowest py-5 text-body-md text-light-on-surface-variant">
        <div class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-between gap-gutter-md px-page-margin">
            <div>
                <strong class="text-light-on-surface">NexStore</strong> — Desafio Técnico PHP Pleno com <code>Slim 4</code> + <code>Tailwind CSS</code> + <code>PDO MySQL</code>.
            </div>
            <div class="flex flex-wrap items-center gap-3.5">
                <a href="/" class="hover:text-light-primary">Vitrine</a>
                <a href="/carrinho" class="hover:text-light-primary">Carrinho</a>
                <a href="/checkout" class="hover:text-light-primary">Checkout</a>
                <a href="/pedidos" class="hover:text-light-primary">Pedidos</a>
                <a href="/admin/produtos" class="hover:text-light-primary">Admin Produtos</a>
                <a href="/admin/cupons" class="hover:text-light-primary">Cupons</a>
            </div>
        </div>
    </footer>

    <div id="toastContainer" class="fixed bottom-5 right-5 z-50 flex max-w-sm flex-col gap-2" aria-live="polite"></div>
    <script src="/assets/js/store.js"></script>
    <script src="/assets/js/pages.js"></script>
</body>
</html>
