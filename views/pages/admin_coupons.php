<div class="flex flex-wrap items-end justify-between gap-gutter-md">
    <div class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Admin Cupons</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Consome <code>GET /api/coupons</code>. Cada cupom do seed cobre uma regra diferente de validação no checkout.</p>
    </div>
    <button type="button" id="couponsReload" class="inline-flex items-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2 font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">refresh</span>
        <span>Atualizar</span>
    </button>
</div>

<section class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl shadow-sm">
    <div id="couponsGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-lg"></div>
</section>
