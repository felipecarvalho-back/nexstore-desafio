<div class="flex flex-wrap items-end justify-between gap-gutter-md">
    <div class="flex flex-col items-start gap-1.5">
        <span class="inline-flex items-center gap-1 rounded-full bg-success-container px-3 py-1 font-label text-label-sm text-on-success-container">
            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">lock</span>
            <span>Checkout transacional</span>
        </span>
        <h1 class="font-headline text-headline-lg text-light-on-surface">Finalizar pedido</h1>
        <p class="font-body text-body-md text-light-on-surface-variant">Preencha os dados do cliente para confirmar a compra e reservar o estoque.</p>
    </div>
    <a href="/carrinho" class="inline-flex items-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2 font-label text-label-lg text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
        <span>Voltar para o carrinho</span>
    </a>
</div>

<div id="checkoutEmpty" class="hidden rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl shadow-sm">
    <div class="rounded-lg border border-dashed border-light-outline-variant bg-light-surface-container-low p-8 text-center">
        <strong class="block font-headline text-title-lg text-light-on-surface mb-1.5">Seu carrinho está vazio</strong>
        <p class="text-body-md text-light-on-surface-variant mb-4">Adicione produtos na vitrine antes de finalizar a compra.</p>
        <a href="/" class="inline-flex items-center justify-center rounded-full bg-light-primary px-6 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">Explorar catálogo</a>
    </div>
</div>

<div id="checkoutLayout" class="grid grid-cols-1 lg:grid-cols-12 items-start gap-gutter-xl">
    <section aria-label="Dados do comprador" class="lg:col-span-7 rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl shadow-sm">
        <div class="mb-5">
            <h2 class="font-headline text-headline-md text-light-on-surface">Dados do comprador</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Identificação para emissão do comprovante.</p>
        </div>

        <form id="checkoutForm" class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-1.5">
                <label for="customerName" class="font-label text-label-lg text-light-on-surface">Nome completo</label>
                <input type="text" id="customerName" placeholder="Ex.: Marina Costa" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-lg text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-light-primary/20">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="customerEmail" class="font-label text-label-lg text-light-on-surface">E-mail para comprovante</label>
                <input type="email" id="customerEmail" placeholder="marina.costa@nexstore.com.br" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-lg text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-light-primary/20">
            </div>

            <div class="flex flex-col gap-2 border-t border-light-outline-variant pt-4">
                <label for="checkoutCouponInput" class="font-label text-label-lg text-light-on-surface">Cupom de desconto (opcional)</label>
                <div class="flex items-center gap-2">
                    <input type="text" id="checkoutCouponInput" placeholder="Ex.: BEMVINDO10" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-mono text-mono-md uppercase text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-light-primary/20">
                    <button type="button" id="checkoutApplyCouponBtn" class="shrink-0 rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2.5 font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">Aplicar</button>
                    <button type="button" id="checkoutRemoveCouponBtn" class="hidden shrink-0 rounded-full border border-light-outline-variant px-4 py-2.5 font-label text-label-sm text-light-on-surface-variant hover:bg-light-surface-container-low">Remover</button>
                </div>
                <div id="checkoutCouponFeedback" class="hidden rounded-md px-3 py-2 text-label-sm"></div>
            </div>

            <div class="flex items-start gap-gutter-md rounded-md bg-light-surface-container-low p-gutter-md">
                <span class="material-symbols-outlined text-[20px] text-light-primary shrink-0" aria-hidden="true">verified_user</span>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Ao confirmar, os preços, descontos e disponibilidade em estoque são validados no servidor em transação única (<code>SELECT ... FOR UPDATE</code>) antes da emissão do pedido.
                </p>
            </div>

            <button type="submit" id="placeOrderBtn" class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-light-primary px-6 py-3.5 font-label text-label-lg text-light-on-primary tabular-nums transition-colors duration-state-change ease-state-change hover:bg-light-primary-container disabled:opacity-45">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
                <span id="placeOrderBtnLabel">Confirmar pedido</span>
            </button>
        </form>
    </section>

    <aside aria-label="Resumo dos itens" class="lg:col-span-5 lg:sticky lg:top-24 flex flex-col gap-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl shadow-sm">
        <div class="flex items-center justify-between">
            <h2 class="font-headline text-headline-md text-light-on-surface">Resumo dos itens</h2>
            <span id="checkoutItemsCount" class="font-mono text-mono-md text-light-on-surface-variant tabular-nums">0 itens</span>
        </div>

        <div id="checkoutItemsList" class="flex flex-col divide-y divide-light-outline-variant"></div>

        <dl class="flex flex-col gap-2.5 rounded-md bg-light-surface-container-low p-gutter-lg">
            <div class="flex items-center justify-between text-body-md text-light-on-surface-variant">
                <dt>Subtotal</dt>
                <dd id="checkoutSubtotal" class="font-mono font-semibold text-light-on-surface tabular-nums">R$ 0,00</dd>
            </div>
            <div class="flex items-center justify-between text-body-md text-light-on-surface-variant">
                <dt>Desconto</dt>
                <dd id="checkoutDiscount" class="font-mono font-semibold text-success tabular-nums">- R$ 0,00</dd>
            </div>
            <div class="flex items-center justify-between border-t border-light-outline-variant pt-2.5">
                <dt class="font-headline text-title-md text-light-on-surface">Total a pagar</dt>
                <dd id="checkoutTotal" class="font-mono text-title-lg font-bold text-light-primary tabular-nums">R$ 0,00</dd>
            </div>
        </dl>
    </aside>
</div>
