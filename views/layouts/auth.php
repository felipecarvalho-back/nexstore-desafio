<?php
/** @var string $pageTitle */
/** @var string $content */
/** @var array<int, array{type: string, message: string}> $flashes */
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <?php require BASE_PATH . '/views/partials/head.php'; ?>
</head>
<body x-data class="min-h-screen flex flex-col bg-light-surface text-light-on-surface font-body antialiased">
    <main class="mx-auto flex w-full max-w-5xl flex-1 flex-col justify-center px-page-margin py-10">
        <?php if (!empty($flashes)): ?>
            <div class="mb-5">
                <?php require BASE_PATH . '/views/partials/flash.php'; ?>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>
</body>
</html>
