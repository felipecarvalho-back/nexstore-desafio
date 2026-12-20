(() => {
    'use strict';

    const S = window.NexStore;
    const {
        el, money, escapeHtml, lowStockThreshold,
        productImage, productSpecs, stockBadge, stockInlineText,
        showToast, apiRequest, renderNotImplemented,
    } = S;

    function productCardHtml(p) {
        const stock = Number(p.stock || 0);
        const img = productImage(p);
        const desc = p.description || 'Equipamento selecionado NexStore com garantia oficial e nota fiscal.';
        return `
            <article class="product-card">
                <div class="product-top">
                    <a href="/produtos/${p.id}" class="product-thumb" aria-label="Ver ${escapeHtml(p.name)}">
                        <img src="${img}" alt="${escapeHtml(p.name)}" loading="lazy">
                    </a>
                    <div class="product-meta-line">
                        <span class="cat-pill">${escapeHtml(p.category)}</span>
                        <span class="sku-mono">${escapeHtml(p.sku)}</span>
                    </div>
                    <h3 class="product-name"><a href="/produtos/${p.id}">${escapeHtml(p.name)}</a></h3>
                    <p class="product-desc-short">${escapeHtml(desc)}</p>
                </div>

                <footer class="product-footer">
                    <div class="product-price-col">
                        <span class="product-price">${money(p.price)}</span>
                        ${stockInlineText(stock)}
                    </div>
                    <button type="button" class="btn btn-primary btn-sm" data-add-id="${p.id}" ${stock === 0 ? 'disabled' : ''}>
                        <span class="material-symbols-outlined" aria-hidden="true">${stock === 0 ? 'block' : 'add_shopping_cart'}</span>
                        <span>${stock === 0 ? 'Esgotado' : 'Adicionar'}</span>
                    </button>
                </footer>
            </article>
        `;
    }

    function bindProductCards(container, list) {
        container.querySelectorAll('[data-add-id]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const prod = list.find((p) => Number(p.id) === Number(btn.dataset.addId));
                if (prod) S.addToCart(prod, 1);
            });
        });
    }

    // =========================================================================
    // PÁGINA 1: VITRINE (/)
    // =========================================================================
    function initHomePage() {
        const grid = el('catalogGrid');
        const searchInput = el('homeSearch');
        const searchForm = el('homeSearchForm');
        const sortSelect = el('homeSort');
        const inStockCheck = el('homeInStockOnly');
        const chipsContainer = el('homeCategoryChips');
        const resultsCount = el('resultsCount');
        const heroSkuCount = el('heroSkuCount');
        let activeCategory = '';
        let knownCategories = [];

        function renderChips() {
            const list = [{ label: 'Todas', value: '' }, ...knownCategories.map((c) => ({ label: c, value: c }))];
            chipsContainer.innerHTML = list.map((item) => `
                <button type="button" class="chip ${activeCategory === item.value ? 'active' : ''}" data-category="${escapeHtml(item.value)}" aria-pressed="${activeCategory === item.value}">
                    ${escapeHtml(item.label)}
                </button>
            `).join('');

            chipsContainer.querySelectorAll('.chip').forEach((chip) => {
                chip.addEventListener('click', () => {
                    activeCategory = chip.dataset.category || '';
                    renderChips();
                    load();
                });
            });
        }

        async function load() {
            const params = new URLSearchParams();
            if (searchInput.value.trim()) params.set('search', searchInput.value.trim());
            if (activeCategory) params.set('category', activeCategory);
            if (inStockCheck.checked) params.set('in_stock', '1');
            if (sortSelect.value) params.set('sort', sortSelect.value);

            const url = '/api/products' + (params.toString() ? `?${params}` : '');
            const res = await apiRequest('GET', url);

            if (res.status === 501) {
                resultsCount.textContent = 'HTTP 501';
                renderNotImplemented(grid, res.data.endpoint || 'GET /api/products', res.data.hint);
                return;
            }
            if (!res.ok) {
                grid.innerHTML = `<div class="empty-state"><strong>Erro ao carregar vitrine</strong><p>${escapeHtml(res.data.message || '')}</p></div>`;
                return;
            }

            const products = res.data.data || [];
            if (Array.isArray(res.data.categories) && res.data.categories.length > 0) {
                knownCategories = res.data.categories;
                renderChips();
            }

            resultsCount.textContent = `${products.length} ${products.length === 1 ? 'produto' : 'produtos'}`;
            if (!activeCategory && !searchInput.value.trim() && !inStockCheck.checked && heroSkuCount) {
                heroSkuCount.textContent = `${products.length} SKUs ativos`;
            }

            if (products.length === 0) {
                grid.innerHTML = '<div class="empty-state"><strong>Nenhum produto encontrado</strong><p>Tente ajustar os filtros de busca ou categoria.</p></div>';
                return;
            }

            grid.innerHTML = products.map(productCardHtml).join('');
            bindProductCards(grid, products);
        }

        let timer;
        searchInput.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(load, 220);
        });
        searchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            clearTimeout(timer);
            load();
        });
        sortSelect.addEventListener('change', load);
        inStockCheck.addEventListener('change', load);
        el('homeReload').addEventListener('click', load);
        el('heroInStockBtn')?.addEventListener('click', () => {
            inStockCheck.checked = true;
            load();
            el('catalogo')?.scrollIntoView({ behavior: 'smooth' });
        });
        S.onModeChange(load);
        load();
    }

    // =========================================================================
    // PÁGINA 2: DETALHE DO PRODUTO (/produtos/{id})
    // =========================================================================
    function initProductDetailPage() {
        const productId = Number(document.body.dataset.productId || 0);
        const container = el('productDetailContainer');
        const relatedSection = el('relatedSection');
        const relatedGrid = el('relatedGrid');

        async function load() {
            const res = await apiRequest('GET', `/api/products/${productId}`);
            relatedSection.classList.add('hidden');

            if (res.status === 501) {
                renderNotImplemented(container, res.data.endpoint || `GET /api/products/${productId}`, res.data.hint);
                return;
            }
            if (res.status === 404) {
                container.innerHTML = '<div class="empty-state"><strong>Produto não encontrado</strong><p>O item solicitado não existe no catálogo.</p><a href="/" class="btn btn-primary">Voltar para a Vitrine</a></div>';
                return;
            }
            if (!res.ok) {
                container.innerHTML = `<div class="empty-state"><strong>Erro ao carregar produto</strong><p>${escapeHtml(res.data.message || '')}</p></div>`;
                return;
            }

            const prod = res.data.data;
            const img = productImage(prod);
            const specs = productSpecs(prod);
            const stock = Number(prod.stock || 0);
            const inactive = prod.active === false || prod.active === 0;
            el('detailCategoryCrumb').textContent = prod.category;
            el('detailBreadcrumb').textContent = prod.sku;
            document.title = `${prod.name} — NexStore`;

            container.innerHTML = `
                <div class="detail-grid">
                    <div class="detail-gallery">
                        <div class="detail-image-box">
                            <img src="${img}" alt="${escapeHtml(prod.name)}">
                        </div>
                        <div class="specs-grid">
                            ${specs.map(([label, val]) => `
                                <div class="spec-card">
                                    <span class="spec-label">${escapeHtml(label)}</span>
                                    <span class="spec-value">${escapeHtml(val)}</span>
                                </div>
                            `).join('')}
                        </div>
                    </div>

                    <div class="detail-info">
                        <div class="detail-meta-bar">
                            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                <span class="cat-pill">${escapeHtml(prod.category)}</span>
                                <span class="sku-mono">SKU: ${escapeHtml(prod.sku)}</span>
                                ${inactive ? '<span class="badge badge-muted">Inativo</span>' : ''}
                            </div>
                            ${stockBadge(stock)}
                        </div>

                        <h1 class="detail-title">${escapeHtml(prod.name)}</h1>

                        <div class="detail-price">${money(prod.price)}</div>

                        <p class="detail-desc">${escapeHtml(prod.description || 'Produto disponível no catálogo NexStore. Adicione ao carrinho para testar a compra transacional com validação de estoque e cupons.')}</p>

                        <div class="detail-buy-box">
                            <div class="detail-qty-row">
                                <span class="field-label" style="margin:0;">Quantidade:</span>
                                <div class="stepper">
                                    <button type="button" class="stepper-btn" id="detailQtyMinus" aria-label="Diminuir">
                                        <span class="material-symbols-outlined">remove</span>
                                    </button>
                                    <span class="stepper-val" id="detailQtyVal">1</span>
                                    <button type="button" class="stepper-btn" id="detailQtyPlus" aria-label="Aumentar">
                                        <span class="material-symbols-outlined">add</span>
                                    </button>
                                </div>
                                <span class="muted" style="margin:0;">${stock} disponível(is)</span>
                            </div>

                            <div class="detail-cta-row">
                                <button type="button" id="detailAddBtn" class="btn btn-secondary btn-lg" ${stock === 0 || inactive ? 'disabled' : ''}>
                                    <span class="material-symbols-outlined" aria-hidden="true">add_shopping_cart</span>
                                    <span>Adicionar ao carrinho</span>
                                </button>
                                <button type="button" id="detailBuyNowBtn" class="btn btn-primary btn-lg" ${stock === 0 || inactive ? 'disabled' : ''}>
                                    <span>Comprar agora</span>
                                    <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
                                </button>
                            </div>
                        </div>

                        <div class="checkout-note">
                            <span class="material-symbols-outlined" aria-hidden="true">verified</span>
                            <span>Garantia oficial, nota fiscal e baixa de estoque atômica via transação PDO no checkout.</span>
                        </div>
                    </div>
                </div>
            `;

            let qty = 1;
            const qtyVal = el('detailQtyVal');
            el('detailQtyMinus')?.addEventListener('click', () => {
                qty = Math.max(1, qty - 1);
                qtyVal.textContent = String(qty);
            });
            el('detailQtyPlus')?.addEventListener('click', () => {
                qty = Math.min(Math.max(1, stock), qty + 1);
                qtyVal.textContent = String(qty);
            });
            el('detailAddBtn')?.addEventListener('click', () => {
                S.addToCart(prod, qty);
            });
            el('detailBuyNowBtn')?.addEventListener('click', () => {
                if (S.addToCart(prod, qty)) window.location.href = '/checkout';
            });

            const related = res.data.related || [];
            if (related.length > 0) {
                relatedSection.classList.remove('hidden');
                relatedGrid.innerHTML = related.map(productCardHtml).join('');
                bindProductCards(relatedGrid, related);
            }
        }

        S.onModeChange(load);
        load();
    }

    // =========================================================================
    // PÁGINA 3: CARRINHO (/carrinho)
    // =========================================================================
    function initCartPage() {
        const wrap = el('cartTableWrap');
        const subtitle = el('cartSubtitle');
        const couponInput = el('couponInput');
        const chipWrap = el('appliedCouponChipWrap');
        const feedback = el('couponFeedback');

        const urlCoupon = new URLSearchParams(window.location.search).get('coupon');
        if (urlCoupon) couponInput.value = urlCoupon.toUpperCase();
        else if (S.getCoupon()?.code) couponInput.value = S.getCoupon().code;

        function render() {
            const cart = S.getCart();
            const totalQty = cart.reduce((s, i) => s + Number(i.quantity || 0), 0);
            const subtotal = S.getCartSubtotal();
            const coupon = S.getCoupon();
            const discount = coupon ? Number(coupon.discount || 0) : 0;
            const total = Math.max(0, subtotal - discount);

            subtitle.textContent = `${totalQty} ${totalQty === 1 ? 'item selecionado' : 'itens selecionados'} • estoque reservado no checkout`;
            el('cartSubtotal').textContent = money(subtotal);
            el('cartDiscount').textContent = `- ${money(discount)}`;
            el('cartTotal').textContent = money(total);

            const checkoutBtn = el('goToCheckoutBtn');
            checkoutBtn.classList.toggle('disabled', cart.length === 0);
            checkoutBtn.setAttribute('aria-disabled', String(cart.length === 0));

            if (coupon) {
                chipWrap.classList.remove('hidden');
                chipWrap.innerHTML = `
                    <span class="coupon-chip">
                        <span>${escapeHtml(coupon.code)}</span>
                        <button type="button" id="removeCouponChipBtn" aria-label="Remover cupom">
                            <span class="material-symbols-outlined" style="font-size:16px">close</span>
                        </button>
                    </span>
                `;
                el('removeCouponChipBtn')?.addEventListener('click', () => {
                    S.setCoupon(null);
                    feedback.classList.add('hidden');
                    render();
                });
            } else {
                chipWrap.classList.add('hidden');
                chipWrap.innerHTML = '';
            }

            if (cart.length === 0) {
                wrap.innerHTML = `
                    <div class="card">
                        <div class="empty-state">
                            <strong>Seu carrinho está vazio</strong>
                            <p>Explore a vitrine e adicione produtos para testar cupons e checkout.</p>
                            <a href="/" class="btn btn-primary">Explorar catálogo</a>
                        </div>
                    </div>
                `;
                return;
            }

            wrap.innerHTML = cart.map((item) => `
                <article class="cart-item-card">
                    <div class="cart-item-left">
                        <a href="/produtos/${item.product_id}" class="cart-thumb">
                            <img src="${productImage(item)}" alt="${escapeHtml(item.name)}">
                        </a>
                        <div>
                            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                <span class="cat-pill">${escapeHtml(item.category || 'Produto')}</span>
                                <span class="sku-mono">${escapeHtml(item.sku)}</span>
                            </div>
                            <a href="/produtos/${item.product_id}" class="cart-item-title">${escapeHtml(item.name)}</a>
                            <span class="muted tabular" style="font-size:13px;">Unitário: ${money(item.price)} • ${item.stock} disponíveis</span>
                        </div>
                    </div>

                    <div class="cart-item-right">
                        <div class="stepper">
                            <button type="button" class="stepper-btn" data-qty-id="${item.product_id}" data-delta="-1" aria-label="Diminuir">
                                <span class="material-symbols-outlined">remove</span>
                            </button>
                            <span class="stepper-val">${item.quantity}</span>
                            <button type="button" class="stepper-btn" data-qty-id="${item.product_id}" data-delta="1" aria-label="Aumentar">
                                <span class="material-symbols-outlined">add</span>
                            </button>
                        </div>

                        <span class="cart-line-total">${money(item.price * item.quantity)}</span>

                        <button type="button" class="btn-icon-circle" data-remove-id="${item.product_id}" aria-label="Remover item">
                            <span class="material-symbols-outlined" style="font-size:20px">delete</span>
                        </button>
                    </div>
                </article>
            `).join('');

            wrap.querySelectorAll('[data-qty-id]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const id = Number(btn.dataset.qtyId);
                    const delta = Number(btn.dataset.delta);
                    const next = S.getCart();
                    const idx = next.findIndex((i) => i.product_id === id);
                    if (idx === -1) return;
                    const newQty = next[idx].quantity + delta;
                    if (newQty <= 0) next.splice(idx, 1);
                    else if (newQty > next[idx].stock) {
                        showToast(`Estoque disponível: ${next[idx].stock} un.`, 'warning');
                        return;
                    } else next[idx].quantity = newQty;
                    S.setCart(next);
                    S.setCoupon(null);
                    feedback.classList.add('hidden');
                    render();
                });
            });

            wrap.querySelectorAll('[data-remove-id]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const id = Number(btn.dataset.removeId);
                    S.setCart(S.getCart().filter((i) => i.product_id !== id));
                    S.setCoupon(null);
                    feedback.classList.add('hidden');
                    render();
                });
            });
        }

        async function applyCoupon() {
            const code = couponInput.value.trim().toUpperCase();
            const subtotal = S.getCartSubtotal();
            if (!code) return showToast('Digite um código de cupom.', 'warning');
            if (subtotal <= 0) return showToast('Adicione itens ao carrinho primeiro.', 'warning');

            const res = await apiRequest('POST', '/api/coupons/validate', { code, subtotal });
            feedback.classList.remove('hidden', 'ok', 'err');
            if (!res.ok) {
                S.setCoupon(null);
                feedback.classList.add('err');
                feedback.textContent = res.data.message || `Erro HTTP ${res.status}.`;
                render();
                return;
            }
            S.setCoupon({ code: res.data.coupon?.code || code, discount: Number(res.data.discount || 0) });
            feedback.classList.add('ok');
            feedback.textContent = res.data.message || `Cupom ${code} aplicado!`;
            render();
        }

        el('applyCouponBtn').addEventListener('click', applyCoupon);
        el('clearCartBtn').addEventListener('click', () => {
            S.setCart([]);
            S.setCoupon(null);
            feedback.classList.add('hidden');
            render();
        });
        S.onModeChange(() => {
            S.setCoupon(null);
            feedback.classList.add('hidden');
            render();
        });
        render();
        if (urlCoupon && S.getCart().length > 0) applyCoupon();
    }

    // =========================================================================
    // PÁGINA 4: CHECKOUT (/checkout)
    // =========================================================================
    function initCheckoutPage() {
        const emptyBox = el('checkoutEmpty');
        const layout = el('checkoutLayout');
        const couponInput = el('checkoutCouponInput');
        const feedback = el('checkoutCouponFeedback');
        const removeBtn = el('checkoutRemoveCouponBtn');

        function render() {
            const cart = S.getCart();
            if (cart.length === 0) {
                emptyBox.classList.remove('hidden');
                layout.classList.add('hidden');
                return;
            }
            emptyBox.classList.add('hidden');
            layout.classList.remove('hidden');

            const count = cart.reduce((s, i) => s + i.quantity, 0);
            const subtotal = S.getCartSubtotal();
            const coupon = S.getCoupon();
            const discount = coupon ? Number(coupon.discount || 0) : 0;
            const total = Math.max(0, subtotal - discount);

            el('checkoutItemsCount').textContent = `${count} ${count === 1 ? 'item' : 'itens'}`;
            el('checkoutItemsList').innerHTML = cart.map((i) => `
                <div class="checkout-item-row">
                    <div class="checkout-item-left">
                        <img src="${productImage(i)}" alt="${escapeHtml(i.name)}" class="checkout-thumb">
                        <div>
                            <strong style="display:block;font-size:14px;">${escapeHtml(i.name)}</strong>
                            <span class="sku-mono">${i.quantity}× ${money(i.price)}</span>
                        </div>
                    </div>
                    <strong class="mono tabular">${money(i.price * i.quantity)}</strong>
                </div>
            `).join('');

            el('checkoutSubtotal').textContent = money(subtotal);
            el('checkoutDiscount').textContent = `- ${money(discount)}`;
            el('checkoutTotal').textContent = money(total);
            el('placeOrderBtnLabel').textContent = `Confirmar pedido • ${money(total)}`;

            if (coupon) {
                couponInput.value = coupon.code;
                feedback.className = 'coupon-feedback ok';
                feedback.textContent = `Cupom ${coupon.code} ativo (-${money(coupon.discount)}).`;
                removeBtn.classList.remove('hidden');
            } else {
                removeBtn.classList.add('hidden');
            }
        }

        el('checkoutApplyCouponBtn').addEventListener('click', async () => {
            const code = couponInput.value.trim().toUpperCase();
            if (!code) return showToast('Informe um código de cupom.', 'warning');
            const res = await apiRequest('POST', '/api/coupons/validate', { code, subtotal: S.getCartSubtotal() });
            feedback.classList.remove('hidden', 'ok', 'err');
            if (!res.ok) {
                S.setCoupon(null);
                feedback.classList.add('err');
                feedback.textContent = res.data.message || `Erro HTTP ${res.status}.`;
                render();
                return;
            }
            S.setCoupon({ code: res.data.coupon?.code || code, discount: Number(res.data.discount || 0) });
            feedback.classList.add('ok');
            feedback.textContent = res.data.message || `Cupom ${code} aplicado!`;
            render();
        });

        removeBtn.addEventListener('click', () => {
            S.setCoupon(null);
            couponInput.value = '';
            feedback.classList.add('hidden');
            render();
        });

        el('checkoutForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const cart = S.getCart();
            if (cart.length === 0) return;

            const payload = {
                customer_name: el('customerName').value.trim(),
                customer_email: el('customerEmail').value.trim(),
                coupon_code: S.getCoupon()?.code || null,
                items: cart.map((i) => ({ product_id: i.product_id, quantity: i.quantity })),
            };

            const btn = el('placeOrderBtn');
            btn.disabled = true;
            const res = await apiRequest('POST', '/api/orders', payload);
            btn.disabled = false;

            if (!res.ok) {
                showToast(res.data.message || `Erro HTTP ${res.status} ao criar pedido.`, res.status === 501 ? 'warning' : 'error');
                return;
            }

            S.setCart([]);
            S.setCoupon(null);
            const createdId = res.data.data?.id;
            window.location.href = createdId ? `/pedidos/${createdId}?created=1` : '/pedidos';
        });

        S.onModeChange(render);
        render();
    }

    // =========================================================================
    // PÁGINA 5: PEDIDOS (/pedidos)
    // =========================================================================
    function initOrdersPage() {
        let statusFilter = '';
        const listEl = el('ordersList');

        async function load() {
            const url = statusFilter ? `/api/orders?status=${encodeURIComponent(statusFilter)}` : '/api/orders';
            const res = await apiRequest('GET', url);

            if (res.status === 501) {
                renderNotImplemented(listEl, res.data.endpoint || 'GET /api/orders', res.data.hint);
                return;
            }
            if (!res.ok) {
                listEl.innerHTML = `<div class="empty-state"><strong>Erro ao carregar pedidos</strong><p>${escapeHtml(res.data.message || '')}</p></div>`;
                return;
            }

            const orders = res.data.data || [];
            const summary = res.data.summary || {};
            el('ordersKpiRevenue').textContent = money(summary.confirmed_revenue || 0);
            el('ordersKpiConfirmed').textContent = String(summary.confirmed_count || 0);
            el('ordersKpiCancelled').textContent = String(summary.cancelled_count || 0);

            if (orders.length === 0) {
                listEl.innerHTML = '<div class="empty-state"><strong>Nenhum pedido encontrado</strong><p>Finalize uma compra na vitrine para aparecer aqui.</p><a href="/" class="btn btn-primary">Explorar catálogo</a></div>';
                return;
            }

            listEl.innerHTML = orders.map((o) => {
                const isConfirmed = o.status === 'confirmed';
                const badge = isConfirmed ? '<span class="badge badge-ok">Confirmado</span>' : '<span class="badge badge-danger">Cancelado</span>';
                return `
                    <article class="order-card">
                        <div class="order-head">
                            <div>
                                <a href="/pedidos/${o.id}" class="order-id">Pedido #${o.id}</a>
                                ${badge}
                                ${o.coupon_code ? `<span class="badge badge-info mono" style="margin-left:6px">${escapeHtml(o.coupon_code)}</span>` : ''}
                                <div class="order-meta">${escapeHtml(o.customer_name)} · ${escapeHtml(o.customer_email)} · ${escapeHtml(o.created_at || '')}</div>
                            </div>
                            <div class="order-head-actions">
                                <a href="/pedidos/${o.id}" class="btn btn-secondary btn-sm">Ver comprovante</a>
                                ${isConfirmed ? `<button type="button" class="btn btn-danger-outline btn-sm" data-cancel-id="${o.id}">Cancelar &amp; Estornar</button>` : ''}
                            </div>
                        </div>
                        <div class="order-foot">
                            <span class="muted tabular" style="margin:0;">${(o.items || []).length} item(ns) · Subtotal: ${money(o.subtotal)} · Desconto: -${money(o.discount)}</span>
                            <strong class="mono tabular" style="font-size:16px;color:var(--primary)">Total: ${money(o.total)}</strong>
                        </div>
                    </article>
                `;
            }).join('');

            listEl.querySelectorAll('[data-cancel-id]').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    const id = Number(btn.dataset.cancelId);
                    if (!confirm(`Confirmar cancelamento do Pedido #${id} e estorno do estoque?`)) return;
                    const cRes = await apiRequest('POST', `/api/orders/${id}/cancel`);
                    if (!cRes.ok) {
                        showToast(cRes.data.message || `Erro HTTP ${cRes.status}.`, cRes.status === 501 ? 'warning' : 'error');
                        return;
                    }
                    showToast(cRes.data.message || `Pedido #${id} cancelado.`, 'success');
                    load();
                });
            });
        }

        document.querySelectorAll('#orderStatusFilter .chip').forEach((chip) => {
            chip.addEventListener('click', () => {
                document.querySelectorAll('#orderStatusFilter .chip').forEach((p) => p.classList.remove('active'));
                chip.classList.add('active');
                statusFilter = chip.dataset.status;
                load();
            });
        });

        S.onModeChange(load);
        load();
    }

    // =========================================================================
    // PÁGINA 6: DETALHE DO PEDIDO (/pedidos/{id})
    // =========================================================================
    function initOrderDetailPage() {
        const orderId = Number(document.body.dataset.orderId || 0);
        const container = el('orderDetailContainer');
        if (new URLSearchParams(window.location.search).get('created') === '1') {
            el('orderCreatedBanner').classList.remove('hidden');
        }

        async function load() {
            const res = await apiRequest('GET', `/api/orders/${orderId}`);
            if (res.status === 501) {
                renderNotImplemented(container, res.data.endpoint || `GET /api/orders/${orderId}`, res.data.hint);
                return;
            }
            if (res.status === 404) {
                container.innerHTML = '<div class="empty-state"><strong>Pedido não encontrado</strong><p>Verifique o número informado.</p><a href="/pedidos" class="btn btn-primary">Ver Pedidos</a></div>';
                return;
            }
            if (!res.ok) {
                container.innerHTML = `<div class="empty-state"><strong>Erro ao carregar pedido</strong><p>${escapeHtml(res.data.message || '')}</p></div>`;
                return;
            }

            const o = res.data.data;
            const isConfirmed = o.status === 'confirmed';
            el('orderBreadcrumb').textContent = `#${o.id}`;
            document.title = `Pedido #${o.id} — NexStore`;

            container.innerHTML = `
                <div class="card-header">
                    <div>
                        <h1 style="margin:0;font-family:var(--font-display);font-size:28px;">
                            Pedido #${o.id}
                            ${isConfirmed ? '<span class="badge badge-ok" style="vertical-align:middle;margin-left:8px;">Confirmado</span>' : '<span class="badge badge-danger" style="vertical-align:middle;margin-left:8px;">Cancelado</span>'}
                        </h1>
                        <p class="muted">Realizado em ${escapeHtml(o.created_at || '—')}</p>
                    </div>
                    <div class="page-head-actions">
                        <a href="/pedidos" class="btn btn-secondary">Voltar</a>
                        ${isConfirmed ? '<button type="button" id="detailCancelOrderBtn" class="btn btn-danger-outline">Cancelar &amp; Estornar</button>' : ''}
                    </div>
                </div>

                <div class="order-detail-meta">
                    <div class="meta-tile"><span>Cliente</span><strong>${escapeHtml(o.customer_name)}</strong></div>
                    <div class="meta-tile"><span>E-mail</span><strong>${escapeHtml(o.customer_email)}</strong></div>
                    <div class="meta-tile"><span>Cupom aplicado</span><strong class="mono">${o.coupon_code ? escapeHtml(o.coupon_code) : 'Nenhum'}</strong></div>
                    <div class="meta-tile"><span>Cancelado em</span><strong>${o.cancelled_at ? escapeHtml(o.cancelled_at) : '—'}</strong></div>
                </div>

                <div class="table-wrap" style="margin-bottom:18px;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>SKU</th>
                                <th>Produto</th>
                                <th class="center">Qtd</th>
                                <th class="right">Unitário</th>
                                <th class="right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${(o.items || []).map((it) => `
                                <tr>
                                    <td><code>${escapeHtml(it.sku || '')}</code></td>
                                    <td>
                                        <div class="table-prod-cell">
                                            <img src="${productImage(it)}" alt="" class="table-thumb">
                                            <a href="/produtos/${it.product_id}"><strong>${escapeHtml(it.product_name || 'Produto')}</strong></a>
                                        </div>
                                    </td>
                                    <td class="center mono">${it.quantity}</td>
                                    <td class="right mono tabular">${money(it.unit_price)}</td>
                                    <td class="right mono tabular"><strong>${money(it.line_total)}</strong></td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>

                <dl class="totals" style="max-width:340px;margin-left:auto;margin-bottom:0;">
                    <div><dt>Subtotal</dt><dd>${money(o.subtotal)}</dd></div>
                    <div class="discount-row"><dt>Desconto</dt><dd>- ${money(o.discount)}</dd></div>
                    <div class="grand-total"><dt>Total</dt><dd>${money(o.total)}</dd></div>
                </dl>
            `;

            el('detailCancelOrderBtn')?.addEventListener('click', async () => {
                if (!confirm(`Confirmar cancelamento do Pedido #${o.id} e estorno dos itens ao estoque?`)) return;
                const cRes = await apiRequest('POST', `/api/orders/${o.id}/cancel`);
                if (!cRes.ok) {
                    showToast(cRes.data.message || `Erro HTTP ${cRes.status}.`, cRes.status === 501 ? 'warning' : 'error');
                    return;
                }
                showToast(cRes.data.message || `Pedido #${o.id} cancelado.`, 'success');
                load();
            });
        }

        S.onModeChange(load);
        load();
    }

    // =========================================================================
    // PÁGINA 7: ADMIN PRODUTOS & ESTOQUE (/admin/produtos)
    // =========================================================================
    function initAdminProductsPage() {
        const tbody = el('productsTableBody');
        let allProducts = [];

        const openModal = (id) => el(id).classList.remove('hidden');
        const closeModal = (id) => el(id).classList.add('hidden');

        async function load() {
            const res = await apiRequest('GET', '/api/products?include_inactive=1');
            if (res.status === 501) {
                tbody.innerHTML = '<tr><td colspan="7"><div class="empty-state"><strong>Endpoint ainda não implementado (HTTP 501)</strong><p>Implemente <code>GET /api/products?include_inactive=1</code> ou ative <strong>Com Preview</strong> no topo.</p><button type="button" class="btn btn-secondary btn-sm" id="adminSwitchMock">Ativar Preview (Demo)</button></div></td></tr>';
                el('adminSwitchMock')?.addEventListener('click', () => S.setMode('mock'));
                return;
            }
            if (!res.ok) {
                tbody.innerHTML = `<tr><td colspan="7"><div class="empty-state"><strong>Erro ao carregar produtos</strong><p>${escapeHtml(res.data.message || '')}</p></div></td></tr>`;
                return;
            }

            allProducts = res.data.data || [];
            const active = allProducts.filter((p) => p.active);
            el('adminKpiActive').textContent = String(active.length);
            el('adminKpiTotalFoot').textContent = `${allProducts.length} no catálogo total`;
            el('adminKpiLowStock').textContent = String(active.filter((p) => Number(p.stock) > 0 && Number(p.stock) <= lowStockThreshold).length);
            el('adminKpiOutStock').textContent = String(active.filter((p) => Number(p.stock) === 0).length);

            tbody.innerHTML = allProducts.map((p) => {
                const stock = Number(p.stock || 0);
                const badgeClass = stock === 0 ? 'badge-danger' : stock <= lowStockThreshold ? 'badge-warn' : 'badge-ok';
                return `
                    <tr>
                        <td><code>${escapeHtml(p.sku)}</code></td>
                        <td>
                            <div class="table-prod-cell">
                                <img src="${productImage(p)}" alt="" class="table-thumb">
                                <a href="/produtos/${p.id}"><strong>${escapeHtml(p.name)}</strong></a>
                            </div>
                        </td>
                        <td><span class="cat-pill">${escapeHtml(p.category)}</span></td>
                        <td class="right mono tabular">${money(p.price)}</td>
                        <td class="center"><span class="badge ${badgeClass}">${stock} un.</span></td>
                        <td class="center">${p.active ? '<span class="badge badge-info">Ativo</span>' : '<span class="badge badge-muted">Inativo</span>'}</td>
                        <td class="right">
                            <button type="button" class="btn btn-secondary btn-sm" data-adjust-id="${p.id}">Ajustar estoque</button>
                        </td>
                    </tr>
                `;
            }).join('');

            tbody.querySelectorAll('[data-adjust-id]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const prod = allProducts.find((p) => Number(p.id) === Number(btn.dataset.adjustId));
                    if (!prod) return;
                    el('stockProductId').value = String(prod.id);
                    el('stockProductLabel').textContent = `${prod.sku} — ${prod.name} (estoque atual: ${prod.stock} un.)`;
                    el('stockQuantity').value = '1';
                    el('stockReason').value = '';
                    openModal('stockModal');
                });
            });
        }

        el('openNewProductBtn').addEventListener('click', () => openModal('productModal'));
        el('adminProductsReload').addEventListener('click', load);
        document.querySelectorAll('[data-close-modal]').forEach((node) => {
            node.addEventListener('click', () => closeModal(node.dataset.closeModal));
        });

        el('newProductForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const payload = {
                sku: el('prodSku').value.trim().toUpperCase(),
                name: el('prodName').value.trim(),
                category: el('prodCategory').value.trim(),
                description: el('prodDescription').value.trim(),
                price: Number(el('prodPrice').value),
                stock: Number(el('prodStock').value),
            };
            const res = await apiRequest('POST', '/api/products', payload);
            if (!res.ok) {
                showToast(res.data.message || `Erro HTTP ${res.status}.`, res.status === 501 ? 'warning' : 'error');
                return;
            }
            showToast(res.data.message || 'Produto criado!', 'success');
            el('newProductForm').reset();
            closeModal('productModal');
            load();
        });

        el('stockForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = el('stockProductId').value;
            const payload = {
                type: el('stockType').value,
                quantity: Number(el('stockQuantity').value),
                reason: el('stockReason').value.trim(),
            };
            const res = await apiRequest('PATCH', `/api/products/${id}/stock`, payload);
            if (!res.ok) {
                showToast(res.data.message || `Erro HTTP ${res.status}.`, res.status === 501 ? 'warning' : 'error');
                return;
            }
            showToast(res.data.message || 'Estoque atualizado!', 'success');
            closeModal('stockModal');
            load();
        });

        S.onModeChange(load);
        load();
    }

    // =========================================================================
    // PÁGINA 8: ADMIN CUPONS (/admin/cupons)
    // =========================================================================
    function initAdminCouponsPage() {
        const grid = el('couponsGrid');

        async function load() {
            const res = await apiRequest('GET', '/api/coupons');
            if (res.status === 501) {
                renderNotImplemented(grid, res.data.endpoint || 'GET /api/coupons', res.data.hint);
                return;
            }
            if (!res.ok) {
                grid.innerHTML = `<div class="empty-state"><strong>Erro ao carregar cupons</strong><p>${escapeHtml(res.data.message || '')}</p></div>`;
                return;
            }

            const coupons = res.data.data || [];
            grid.innerHTML = coupons.map((c) => {
                const valLabel = c.type === 'percentage' ? `${Number(c.value)}% OFF` : `${money(c.value)} OFF`;
                const isExpired = c.expires_at && new Date(c.expires_at.replace(' ', 'T')) < new Date();
                const isExhausted = c.max_uses !== null && Number(c.used_count) >= Number(c.max_uses);
                let badge = '<span class="badge badge-ok">Válido</span>';
                if (!c.active) badge = '<span class="badge badge-muted">Inativo</span>';
                else if (isExpired) badge = '<span class="badge badge-danger">Expirado</span>';
                else if (isExhausted) badge = '<span class="badge badge-warn">Esgotado</span>';

                return `
                    <article class="coupon-card">
                        <div class="coupon-card-top">
                            <span class="coupon-code">${escapeHtml(c.code)}</span>
                            ${badge}
                        </div>
                        <div class="coupon-value">${valLabel}</div>
                        <ul class="coupon-rules">
                            <li>Pedido mínimo: ${money(c.min_order_value)}</li>
                            <li>Usos: ${c.used_count} / ${c.max_uses === null ? 'ilimitado' : c.max_uses}</li>
                            <li>Validade: ${c.expires_at ? escapeHtml(c.expires_at) : 'Sem expiração'}</li>
                        </ul>
                        <a href="/carrinho?coupon=${encodeURIComponent(c.code)}" class="btn btn-secondary btn-sm">Usar no carrinho →</a>
                    </article>
                `;
            }).join('');
        }

        el('couponsReload').addEventListener('click', load);
        S.onModeChange(load);
        load();
    }

    // Bootstrap
    S.initChrome();
    const page = document.body.dataset.page;
    const handlers = {
        home: initHomePage,
        'product-detail': initProductDetailPage,
        cart: initCartPage,
        checkout: initCheckoutPage,
        orders: initOrdersPage,
        'order-detail': initOrderDetailPage,
        'admin-products': initAdminProductsPage,
        'admin-coupons': initAdminCouponsPage,
    };
    handlers[page]?.();
})();
