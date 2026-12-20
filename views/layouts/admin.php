<?php
/** @var string $pageTitle */
/** @var string $adminNav */
/** @var string $sectionTitle */
/** @var string $sectionSubtitle */
/** @var string $content */
/** @var array<int, array{type: string, message: string}> $flashes */
/** @var array<string, mixed>|null $authUser */

$adminName = (string) ($authUser['name'] ?? 'Administrador NexStore');
$adminEmail = (string) ($authUser['email'] ?? 'admin@nexstore.com.br');

$sideLink = static fn (bool $active): string => $active
    ? 'flex items-center gap-3 rounded bg-light-primary px-3 py-2 font-label text-label-lg text-light-on-primary'
    : 'flex items-center gap-3 rounded px-3 py-2 font-label text-label-lg text-light-on-surface-variant transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low hover:text-light-on-surface';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <?php require BASE_PATH . '/views/partials/head.php'; ?>
</head>
<body x-data="{ sidebarOpen: false }" class="min-h-screen bg-light-surface text-light-on-surface font-body antialiased">
    <div class="flex min-h-screen">
        <!-- Backdrop mobile -->
        <div
            x-cloak
            x-show="sidebarOpen"
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-light-on-surface/40 lg:hidden"
        ></div>

        <!-- Sidebar Administrativa -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 flex w-64 shrink-0 flex-col justify-between border-r border-light-outline-variant bg-light-surface-container-lowest p-4 transition-transform duration-150 lg:static"
            aria-label="Menu do Painel Administrativo"
        >
            <div class="flex flex-col gap-6">
                <div class="flex items-center justify-between border-b border-light-outline-variant pb-4">
                    <a href="/admin" class="flex items-center gap-2.5">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded bg-light-primary text-light-on-primary" aria-hidden="true">
                            <span class="material-symbols-outlined text-[18px]">admin_panel_settings</span>
                        </span>
                        <div class="flex flex-col">
                            <span class="font-headline text-title-md leading-none text-light-on-surface">NexStore</span>
                            <span class="mt-1 font-mono text-[11px] uppercase tracking-wider text-light-secondary">Backoffice</span>
                        </div>
                    </a>
                    <button type="button" @click="sidebarOpen = false" class="inline-flex h-8 w-8 items-center justify-center rounded border border-light-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low lg:hidden" aria-label="Fechar menu">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>

                <div>
                    <span class="mb-2 block px-3 font-mono text-[11px] uppercase tracking-wider text-light-on-surface-variant">Operação</span>
                    <nav class="flex flex-col gap-1">
                        <a href="/admin" class="<?= $sideLink(($adminNav ?? '') === 'dashboard') ?>">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dashboard</span>
                            <span>Visão Geral</span>
                        </a>
                        <a href="/admin/produtos" class="<?= $sideLink(($adminNav ?? '') === 'products') ?>">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">inventory_2</span>
                            <span>Produtos &amp; Estoque</span>
                        </a>
                        <a href="/admin/pedidos" class="<?= $sideLink(($adminNav ?? '') === 'orders') ?>">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">receipt_long</span>
                            <span>Pedidos da Loja</span>
                        </a>
                        <a href="/admin/cupons" class="<?= $sideLink(($adminNav ?? '') === 'coupons') ?>">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">confirmation_number</span>
                            <span>Cupons de Desconto</span>
                        </a>
                    </nav>
                </div>

                <div>
                    <span class="mb-2 block px-3 font-mono text-[11px] uppercase tracking-wider text-light-on-surface-variant">Atalhos</span>
                    <nav class="flex flex-col gap-1">
                        <a href="/" class="flex items-center gap-3 rounded px-3 py-2 font-label text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:bg-light-surface-container-low hover:text-light-on-surface">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">storefront</span>
                            <span>Abrir Vitrine da Loja</span>
                        </a>
                        <a href="/login" class="flex items-center gap-3 rounded px-3 py-2 font-label text-label-lg text-light-on-surface-variant transition-colors duration-state-change hover:bg-light-surface-container-low hover:text-light-on-surface">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">lock_person</span>
                            <span>Tela de Login</span>
                        </a>
                    </nav>
                </div>
            </div>

            <div class="flex flex-col gap-3 border-t border-light-outline-variant pt-4">
                <div class="flex items-center gap-2.5 rounded-md border border-light-outline-variant bg-light-surface-container-low p-2.5">
                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded bg-light-primary font-mono text-mono-md font-semibold text-light-on-primary">AD</span>
                    <div class="min-w-0 flex-1">
                        <strong class="block truncate text-label-lg text-light-on-surface"><?= htmlspecialchars($adminName, ENT_QUOTES, 'UTF-8') ?></strong>
                        <span class="block truncate font-mono text-[11px] text-light-on-surface-variant"><?= htmlspecialchars($adminEmail, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>

                <form method="POST" action="/logout">
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-2 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">logout</span>
                        <span>Encerrar sessão</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Área Principal do Painel -->
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 border-b border-light-outline-variant bg-light-surface-container-lowest px-6 py-3.5">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <button type="button" @click="sidebarOpen = true" class="inline-flex h-8 w-8 items-center justify-center rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low lg:hidden" aria-label="Abrir menu">
                            <span class="material-symbols-outlined text-[18px]">menu</span>
                        </button>
                        <div>
                            <h1 class="font-headline text-title-lg text-light-on-surface"><?= htmlspecialchars($sectionTitle ?? 'Painel Administrativo', ENT_QUOTES, 'UTF-8') ?></h1>
                            <?php if (!empty($sectionSubtitle)): ?>
                                <p class="text-label-sm text-light-on-surface-variant"><?= htmlspecialchars($sectionSubtitle, ENT_QUOTES, 'UTF-8') ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            @click="$store.realtime.checkHealth()"
                            class="inline-flex items-center gap-2 rounded border border-light-outline-variant bg-light-surface-container-low px-3 py-1.5 font-mono text-mono-md text-light-on-surface-variant transition-colors duration-state-change hover:border-light-outline hover:text-light-on-surface"
                            title="Verificar conexão MySQL em tempo real"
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

                        <a href="/" class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-1.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface-container-low">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
                            <span>Ver Loja</span>
                        </a>
                    </div>
                </div>
            </header>

            <div class="flex flex-1 flex-col gap-6 p-6 pb-16">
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

                <?= $content ?>
            </div>
        </div>
    </div>
</body>
</html>
