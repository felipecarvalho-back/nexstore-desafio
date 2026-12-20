<?php
/** @var string $pageTitle */
/** @var string $activeNav */
/** @var string $pageKey */
/** @var int $lowStockThreshold */
/** @var string $content */
/** @var int|null $productId */
/** @var int|null $orderId */
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body
    data-page="<?= htmlspecialchars($pageKey, ENT_QUOTES, 'UTF-8') ?>"
    data-low-stock-threshold="<?= (int) $lowStockThreshold ?>"
    <?php if (isset($productId)): ?>data-product-id="<?= (int) $productId ?>"<?php endif; ?>
    <?php if (isset($orderId)): ?>data-order-id="<?= (int) $orderId ?>"<?php endif; ?>
>
    <header class="site-header">
        <div class="container header-inner">
            <div class="header-left">
                <a href="/" class="brand">
                    <span class="brand-mark" aria-hidden="true">
                        <span class="material-symbols-outlined">storefront</span>
                    </span>
                    <span class="brand-title">NexStore</span>
                </a>

                <nav class="main-nav" aria-label="Navegação principal">
                    <a href="/" class="nav-link <?= $activeNav === 'home' ? 'active' : '' ?>">Vitrine</a>
                    <a href="/pedidos" class="nav-link <?= $activeNav === 'orders' ? 'active' : '' ?>">Pedidos</a>
                    <a href="/admin/produtos" class="nav-link <?= $activeNav === 'admin-products' ? 'active' : '' ?>">Admin Produtos</a>
                    <a href="/admin/cupons" class="nav-link <?= $activeNav === 'admin-coupons' ? 'active' : '' ?>">Admin Cupons</a>
                </nav>
            </div>

            <div class="header-controls">
                <button type="button" id="healthBadge" class="status-pill status-loading" title="Clique para verificar saúde da API e do MySQL">
                    <span class="dot"></span>
                    <span id="healthBadgeText">API...</span>
                </button>

                <div class="mode-switch" role="group" aria-label="Alternar modo de dados">
                    <button type="button" class="mode-btn" data-mode="api" title="Consome diretamente os endpoints PHP/MySQL">Sem Preview</button>
                    <button type="button" class="mode-btn" data-mode="mock" title="Usa dados simulados persistidos no navegador">Com Preview</button>
                </div>

                <button type="button" id="resetPreviewBtn" class="btn btn-ghost btn-xs hidden" title="Restaurar dados iniciais do Preview">
                    Resetar
                </button>

                <a href="/carrinho" class="header-cart-btn">
                    <span class="material-symbols-outlined" aria-hidden="true">shopping_cart</span>
                    <span>Carrinho</span>
                    <span id="headerCartCount" class="cart-badge">0</span>
                </a>
            </div>
        </div>
    </header>

    <div class="container sub-strip">
        <section id="envBanner" class="banner banner-info hidden" role="status">
            <div class="banner-body">
                <strong id="envBannerTitle">Aviso</strong>
                <span id="envBannerMessage"></span>
            </div>
            <button type="button" id="envBannerAction" class="btn btn-sm btn-secondary hidden">Ativar Preview</button>
        </section>

        <section class="http-bar" aria-label="Inspector da última chamada HTTP">
            <div class="http-bar-left">
                <span class="http-label">Última chamada</span>
                <span id="httpMethod" class="http-method">—</span>
                <code id="httpUrl" class="http-url">Aguardando requisição...</code>
            </div>
            <div class="http-bar-right">
                <span id="httpStatus" class="http-status">—</span>
                <span id="httpTime" class="http-time">0 ms</span>
            </div>
        </section>
    </div>

    <main class="container page-main">
        <?= $content ?>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div>
                <strong>NexStore</strong> — Desafio Técnico PHP Pleno com <code>Slim 4</code> + <code>PDO MySQL</code> + <code>Composer</code>.
            </div>
            <div class="footer-links">
                <a href="/">Vitrine</a>
                <a href="/carrinho">Carrinho</a>
                <a href="/checkout">Checkout</a>
                <a href="/pedidos">Pedidos</a>
                <a href="/admin/produtos">Admin Produtos</a>
                <a href="/admin/cupons">Cupons</a>
                <span class="footer-sep">|</span>
                <a href="?preview=0">Sem Preview</a>
                <a href="?preview=1">Com Preview</a>
            </div>
        </div>
    </footer>

    <div id="toastContainer" class="toast-container" aria-live="polite"></div>
    <script src="/assets/js/store.js"></script>
    <script src="/assets/js/pages.js"></script>
</body>
</html>
