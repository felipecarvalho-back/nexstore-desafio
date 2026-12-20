<?php
/** @var array<int, array{type: string, message: string}> $flashes */
if (!empty($flashes)):
?>
<div class="flex flex-col gap-2">
    <?php foreach ($flashes as $flash):
        $type = $flash['type'] ?? 'info';
        [$boxCls, $icon] = match ($type) {
            'success' => ['border-success/35 bg-success-container text-on-success-container', 'check_circle'],
            'warning' => ['border-warning/35 bg-warning-container text-on-warning-container', 'engineering'],
            'error'   => ['border-light-error/35 bg-light-error-container text-light-on-error-container', 'error'],
            default   => ['border-light-outline-variant bg-light-surface-container-low text-light-on-surface', 'info'],
        };
    ?>
    <div x-data="{ open: true }" x-show="open" class="toast-enter flex items-center justify-between gap-3 rounded-md border px-4 py-3 text-body-md <?= $boxCls ?>" role="status">
        <div class="flex items-center gap-2.5">
            <span class="material-symbols-outlined text-[18px] shrink-0" aria-hidden="true"><?= $icon ?></span>
            <span class="font-medium"><?= htmlspecialchars($flash['message'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <button type="button" @click="open = false" class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded opacity-75 transition-opacity duration-state-change hover:opacity-100" aria-label="Fechar aviso">
            <span class="material-symbols-outlined text-[16px]">close</span>
        </button>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
