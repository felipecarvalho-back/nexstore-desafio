<?php
/** @var string $pageTitle */
/** @var string $activeNav */
/** @var int $cartCount */
/** @var string $content */
/** @var array<int, array{type: string, message: string}> $flashes */
/** @var array<string, mixed>|null $authUser */

$navClass = static fn (bool $active): string => $active
    ? 'rounded border border-light-outline-variant bg-light-surface-container-low px-3.5 py-1.5 font-label text-label-lg text-light-on-surface'
    : 'rounded border border-transparent px-3.5 py-1.5 font-label text-label-lg text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low hover:text-light-on-surface';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <?php require BASE_PATH . '/views/partials/head.php'; ?>
</head>
<body x-data class="min-h-screen flex flex-col bg-light-surface text-light-on-surface font-body antialiased">
    <header class="sticky top-0 z-40 border-b border-light-outline-variant bg-light-surface-container-lowest">
        <div class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-between gap-gutter-lg px-page-margin py-gutter-md">
            <div class="flex flex-wrap items-center gap-gutter-xl">
                <a href="/" class="flex items-center gap-2.5 rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded bg-light-primary text-light-on-primary" aria-hidden="true">
                        <span class="material-symbols-outlined text-[18px]">storefront</span>
                    </span>
                    <div class="flex items-baseline gap-2">
                        <span class="font-headline text-title-lg tracking-tight text-light-on-surface">NexStore</span>
                        <span class="hidden sm:inline font-mono text-[11px] uppercase tracking-wider text-light-on-surface-variant">Hardware</span>
                    </div>
                </a>

                <nav class="flex flex-wrap items-center gap-1" aria-label="Navegação da loja">
                    <a href="/" class="<?= $navClass($activeNav === 'home') ?>">Vitrine</a>
                    <a href="/pedidos" class="<?= $navClass($activeNav === 'orders') ?>">Meus Pedidos</a>
                    <a href="/admin" class="rounded border border-transparent px-3.5 py-1.5 font-label text-label-lg text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low hover:text-light-on-surface">Painel Admin</a>
                </nav>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button
                    type="button"
                    @click="$store.realtime.checkHealth()"
                    class="inline-flex items-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-low px-3 py-1.5 font-mono text-mono-md text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:border-light-outline hover:text-light-on-surface"
                    title="Status da API e conexão MySQL em tempo real"
                >
                    <span
                        class="h-2 w-2 rounded-full"
                        :class="{
                            'bg-success': $store.realtime.health.state === 'ok',
                            'bg-warning': $store.realtime.health.state === 'warn',
                            'bg-light-error': $store.realtime.health.state === 'err',
                            'bg-light-outline': $store.realtime.health.state === 'loading'
                        }"
                    ></span>
                    <span x-text="$store.realtime.health.label">MySQL...</span>
                </button>

                <a href="<?= !empty($authUser) ? '/admin' : '/login' ?>" class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change ease-state-change hover:border-light-outline hover:bg-light-surface-container-low">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true"><?= !empty($authUser) ? 'admin_panel_settings' : 'login' ?></span>
                    <span><?= !empty($authUser) ? 'Admin' : 'Entrar' ?></span>
                </a>

                <a href="/carrinho" class="inline-flex items-center justify-center gap-2 rounded bg-light-primary px-3.5 py-1.5 text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                    <span class="material-symbols-outlined text-[17px]" aria-hidden="true">shopping_cart</span>
                    <span class="font-label text-label-lg">Carrinho</span>
                    <span class="inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-light-secondary px-1.5 font-mono text-[11px] font-medium text-light-on-secondary tabular-nums"><?= (int) $cartCount ?></span>
                </a>
            </div>
        </div>
    </header>

    <div class="mx-auto flex w-full max-w-7xl flex-col gap-2.5 px-page-margin pt-3.5">
        <section
            x-cloak
            x-show="$store.realtime.banner.visible"
            class="flex flex-wrap items-center justify-between gap-gutter-md rounded-md border border-warning/35 bg-warning-container px-4 py-3 text-body-md text-on-warning-container"
            role="status"
        >
            <div class="flex flex-wrap items-center gap-2">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">database</span>
                <strong class="font-semibold" x-text="$store.realtime.banner.title"></strong>
                <span x-text="$store.realtime.banner.message"></span>
            </div>
        </section>

        <?php require BASE_PATH . '/views/partials/flash.php'; ?>
    </div>

    <main class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-section px-page-margin py-section pb-20">
        <?= $content ?>
    </main>

    <footer class="border-t border-light-outline-variant bg-light-surface-container-lowest py-5 text-body-md text-light-on-surface-variant">
        <div class="mx-auto flex w-full max-w-7xl flex-wrap items-center justify-between gap-gutter-md px-page-margin">
            <div>
                <strong class="font-semibold text-light-on-surface">NexStore</strong> — Arquitetura <code>Slim 4 MVC</code> + <code>API Tempo Real</code> + <code>PDO MySQL</code>.
            </div>
            <div class="flex flex-wrap items-center gap-4">
                <a href="/" class="transition-colors duration-state-change hover:text-light-on-surface">Vitrine</a>
                <a href="/carrinho" class="transition-colors duration-state-change hover:text-light-on-surface">Carrinho</a>
                <a href="/checkout" class="transition-colors duration-state-change hover:text-light-on-surface">Checkout</a>
                <a href="/pedidos" class="transition-colors duration-state-change hover:text-light-on-surface">Pedidos</a>
                <a href="/login" class="transition-colors duration-state-change hover:text-light-on-surface">Login</a>
                <a href="/admin" class="transition-colors duration-state-change hover:text-light-on-surface">Painel Admin</a>
            </div>
        </div>
    </footer>
</body>
</html>
