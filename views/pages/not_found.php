<?php
/** @var int $statusCode */
/** @var string $errorMessage */
/** @var string $requestedPath */
?>
<section class="mx-auto my-8 max-w-lg rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-10 text-center shadow-sm">
    <span class="mb-2 inline-block font-headline text-display-lg text-light-primary"><?= (int) ($statusCode ?? 404) ?></span>
    <h1 class="mb-2 font-headline text-headline-md text-light-on-surface">
        <?= ($statusCode ?? 404) === 404 ? 'Página não encontrada' : 'Ops! Algo deu errado' ?>
    </h1>
    <p class="text-body-md text-light-on-surface-variant">
        <?= htmlspecialchars($errorMessage ?? 'O endereço solicitado não existe.', ENT_QUOTES, 'UTF-8') ?>
    </p>
    <?php if (!empty($requestedPath)): ?>
        <p class="mt-2"><code><?= htmlspecialchars($requestedPath, ENT_QUOTES, 'UTF-8') ?></code></p>
    <?php endif; ?>
    <div class="mt-6 flex flex-wrap justify-center gap-2.5">
        <a href="/" class="rounded-full bg-light-primary px-6 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">Voltar para a Vitrine</a>
        <a href="/admin" class="rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-5 py-2.5 font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">Ir ao Painel Admin</a>
    </div>
</section>
