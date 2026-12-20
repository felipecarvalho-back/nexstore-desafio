<div class="page-head">
    <div>
        <h1>Carrinho de compras</h1>
        <p id="cartSubtitle" class="muted">Revise seus itens • estoque reservado no checkout</p>
    </div>
    <div class="page-head-actions">
        <a href="/" class="back-pill">
            <span class="material-symbols-outlined" style="font-size:18px" aria-hidden="true">arrow_back</span>
            <span>Continuar comprando</span>
        </a>
        <button type="button" id="clearCartBtn" class="btn btn-danger-outline btn-sm">
            <span class="material-symbols-outlined" aria-hidden="true">delete_sweep</span>
            <span>Limpar</span>
        </button>
    </div>
</div>

<div class="split-layout">
    <section aria-label="Itens do carrinho">
        <div id="cartTableWrap" class="cart-items-stack"></div>
    </section>

    <aside class="card sticky-card" aria-label="Resumo do pedido">
        <div class="card-header">
            <div>
                <h2>Resumo do pedido</h2>
                <p class="muted">Desconto validado no servidor.</p>
            </div>
        </div>

        <div class="coupon-box" style="border-top:none;padding-top:0;">
            <label for="couponInput" class="field-label">Cupom de desconto</label>
            <div class="coupon-row">
                <input type="text" id="couponInput" class="input mono uppercase" placeholder="Ex.: BEMVINDO10">
                <button type="button" id="applyCouponBtn" class="btn btn-secondary">Aplicar</button>
            </div>
            <div id="appliedCouponChipWrap" class="hidden"></div>
            <div id="couponFeedback" class="coupon-feedback hidden"></div>
            <div class="quick-coupons">
                <a href="/admin/cupons" class="muted" style="color:var(--primary);font-weight:600;font-size:13px;">Ver cupons disponíveis →</a>
            </div>
        </div>

        <dl class="totals">
            <div>
                <dt>Subtotal</dt>
                <dd id="cartSubtotal">R$ 0,00</dd>
            </div>
            <div class="discount-row">
                <dt>Desconto</dt>
                <dd id="cartDiscount">- R$ 0,00</dd>
            </div>
            <div class="grand-total">
                <dt>Total estimado</dt>
                <dd id="cartTotal">R$ 0,00</dd>
            </div>
        </dl>

        <a href="/checkout" id="goToCheckoutBtn" class="btn btn-primary btn-lg btn-block">
            <span>Finalizar pedido</span>
            <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
        </a>
    </aside>
</div>
