<?php
/** @var int $statusCode */
/** @var string $errorMessage */
/** @var string $requestedPath */
?>
<section class="card not-found-card">
    <span class="not-found-code"><?= (int) ($statusCode ?? 404) ?></span>
    <h1><?= ($statusCode ?? 404) === 404 ? 'Página não encontrada' : 'Ops! Algo deu errado' ?></h1>
    <p class="muted">
        <?= htmlspecialchars($errorMessage ?? 'O endereço solicitado não existe.', ENT_QUOTES, 'UTF-8') ?>
    </p>
    <?php if (!empty($requestedPath)): ?>
        <p style="margin-top:8px;"><code><?= htmlspecialchars($requestedPath, ENT_QUOTES, 'UTF-8') ?></code></p>
    <?php endif; ?>
    <div class="not-found-actions">
        <a href="/" class="btn btn-primary">Voltar para a Vitrine</a>
        <a href="/pedidos" class="btn btn-secondary">Ver Pedidos</a>
    </div>
</section>
