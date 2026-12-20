<div class="flex flex-wrap items-end justify-between gap-gutter-md">
    <div class="flex flex-col gap-1">
        <h1 class="font-headline text-headline-lg text-light-on-surface">Carrinho de compras</h1>
        <p id="cartSubtitle" class="font-body text-body-md text-light-on-surface-variant">Revise seus itens • estoque reservado no checkout</p>
    </div>
    <div class="flex flex-wrap items-center gap-2.5">
        <a href="/" class="inline-flex items-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2 font-label text-label-lg text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            <span>Continuar comprando</span>
        </a>
        <button type="button" id="clearCartBtn" class="inline-flex items-center gap-1.5 rounded-full border border-light-error/40 bg-light-surface-container-lowest px-4 py-2 font-label text-label-sm text-light-error transition-colors duration-state-change ease-state-change hover:bg-light-error-container hover:text-light-on-error-container">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete_sweep</span>
            <span>Limpar</span>
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 items-start gap-gutter-xl">
    <section aria-label="Itens do carrinho" class="lg:col-span-8">
        <div id="cartTableWrap" class="flex flex-col gap-gutter-md"></div>
    </section>

    <aside aria-label="Resumo do pedido" class="lg:col-span-4 lg:sticky lg:top-24 flex flex-col gap-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl shadow-sm">
        <div>
            <h2 class="font-headline text-title-lg text-light-on-surface">Resumo do pedido</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Desconto validado no servidor.</p>
        </div>

        <div class="flex flex-col gap-2">
            <label for="couponInput" class="font-label text-label-lg text-light-on-surface">Cupom de desconto</label>
            <div class="flex items-center gap-2">
                <input type="text" id="couponInput" placeholder="Ex.: BEMVINDO10" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-3.5 py-2 font-mono text-mono-md uppercase text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-light-primary/20">
                <button type="button" id="applyCouponBtn" class="shrink-0 rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2 font-label text-label-lg text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">Aplicar</button>
            </div>
            <div id="appliedCouponChipWrap" class="hidden"></div>
            <div id="couponFeedback" class="hidden rounded-md px-3 py-2 text-label-sm"></div>
            <a href="/admin/cupons" class="font-label text-label-sm text-light-primary hover:underline">Ver cupons disponíveis →</a>
        </div>

        <dl class="flex flex-col gap-2.5 rounded-md bg-light-surface-container-low p-gutter-lg">
            <div class="flex items-center justify-between text-body-md text-light-on-surface-variant">
                <dt>Subtotal</dt>
                <dd id="cartSubtotal" class="font-mono font-semibold text-light-on-surface tabular-nums">R$ 0,00</dd>
            </div>
            <div class="flex items-center justify-between text-body-md text-light-on-surface-variant">
                <dt>Desconto</dt>
                <dd id="cartDiscount" class="font-mono font-semibold text-success tabular-nums">- R$ 0,00</dd>
            </div>
            <div class="flex items-center justify-between border-t border-light-outline-variant pt-2.5">
                <dt class="font-headline text-title-md text-light-on-surface">Total estimado</dt>
                <dd id="cartTotal" class="font-mono text-title-lg font-bold text-light-primary tabular-nums">R$ 0,00</dd>
            </div>
        </dl>

        <a href="/checkout" id="goToCheckoutBtn" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-light-primary px-6 py-3 font-label text-label-lg text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container">
            <span>Finalizar pedido</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
        </a>
    </aside>
</div>
