<?php
/** @var string|null $todoHint */
if (!empty($todoHint)):
?>
<div class="col-span-full rounded-lg border border-dashed border-light-outline-variant bg-light-surface-container-low p-8 text-center text-light-on-surface-variant">
    <span class="mb-2.5 inline-flex h-10 w-10 items-center justify-center rounded-md border border-light-outline-variant bg-light-surface-container-lowest text-light-primary">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">code_blocks</span>
    </span>
    <strong class="mb-1 block font-headline text-title-md text-light-on-surface">Controller MVC pronto para implementação</strong>
    <p class="mx-auto max-w-2xl text-body-md leading-relaxed">
        <?= htmlspecialchars($todoHint, ENT_QUOTES, 'UTF-8') ?>
    </p>
</div>
<?php endif; ?>
