<div class="page-head">
    <div>
        <span class="badge badge-ok" style="margin-bottom:8px;">
            <span class="material-symbols-outlined" style="font-size:15px" aria-hidden="true">lock</span>
            <span>Checkout transacional</span>
        </span>
        <h1>Finalizar pedido</h1>
        <p class="muted">Preencha os dados do cliente para confirmar a compra e reservar o estoque.</p>
    </div>
    <a href="/carrinho" class="back-pill">
        <span class="material-symbols-outlined" style="font-size:18px" aria-hidden="true">arrow_back</span>
        <span>Voltar para o carrinho</span>
    </a>
</div>

<div id="checkoutEmpty" class="card hidden">
    <div class="empty-state">
        <strong>Seu carrinho está vazio</strong>
        <p>Adicione produtos na vitrine antes de finalizar a compra.</p>
        <a href="/" class="btn btn-primary">Explorar catálogo</a>
    </div>
</div>

<div id="checkoutLayout" class="split-layout-checkout">
    <section class="card" aria-label="Dados do comprador">
        <div class="card-header">
            <div>
                <h2>Dados do comprador</h2>
                <p class="muted">Identificação para emissão do comprovante.</p>
            </div>
        </div>

        <form id="checkoutForm" class="stack">
            <div>
                <label for="customerName" class="field-label">Nome completo</label>
                <input type="text" id="customerName" class="input" placeholder="Ex.: Marina Costa" required>
            </div>
            <div>
                <label for="customerEmail" class="field-label">E-mail para comprovante</label>
                <input type="email" id="customerEmail" class="input" placeholder="marina.costa@nexstore.com.br" required>
            </div>

            <div class="coupon-box">
                <label for="checkoutCouponInput" class="field-label">Cupom de desconto (opcional)</label>
                <div class="coupon-row">
                    <input type="text" id="checkoutCouponInput" class="input mono uppercase" placeholder="Ex.: BEMVINDO10">
                    <button type="button" id="checkoutApplyCouponBtn" class="btn btn-secondary">Aplicar</button>
                    <button type="button" id="checkoutRemoveCouponBtn" class="btn btn-ghost hidden">Remover</button>
                </div>
                <div id="checkoutCouponFeedback" class="coupon-feedback hidden"></div>
            </div>

            <div class="checkout-note">
                <span class="material-symbols-outlined" aria-hidden="true">verified_user</span>
                <span>Ao confirmar, os preços, descontos e disponibilidade em estoque são validados no servidor em transação única (<code>SELECT ... FOR UPDATE</code>) antes da emissão do pedido.</span>
            </div>

            <button type="submit" id="placeOrderBtn" class="btn btn-primary btn-lg btn-block tabular">
                <span class="material-symbols-outlined" aria-hidden="true">check_circle</span>
                <span id="placeOrderBtnLabel">Confirmar pedido</span>
            </button>
        </form>
    </section>

    <aside class="card sticky-card" aria-label="Resumo dos itens">
        <div class="card-header">
            <div>
                <h2>Resumo dos itens</h2>
            </div>
            <span id="checkoutItemsCount" class="sku-mono tabular">0 itens</span>
        </div>

        <div id="checkoutItemsList" class="checkout-item-list"></div>

        <dl class="totals" style="margin-bottom:0;">
            <div>
                <dt>Subtotal</dt>
                <dd id="checkoutSubtotal">R$ 0,00</dd>
            </div>
            <div class="discount-row">
                <dt>Desconto</dt>
                <dd id="checkoutDiscount">- R$ 0,00</dd>
            </div>
            <div class="grand-total">
                <dt>Total a pagar</dt>
                <dd id="checkoutTotal">R$ 0,00</dd>
            </div>
        </dl>
    </aside>
</div>
