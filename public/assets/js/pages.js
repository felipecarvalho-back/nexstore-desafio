(() => {
    'use strict';

    const S = window.NexStore;
    const {
        el, money, escapeHtml, lowStockThreshold,
        productImage, productSpecs, stockBadge, stockInlineText, emptyBoxHtml,
        showToast, apiRequest, renderNotImplemented,
    } = S;

    const chipClass = (active) =>
        active
            ? 'inline-flex items-center gap-1.5 rounded-full border border-light-primary bg-light-primary px-4 py-1.5 font-label text-label-lg text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container'
            : 'inline-flex items-center gap-1.5 rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-1.5 font-label text-label-lg text-light-on-surface transition-colors duration-state-change ease-state-change hover:bg-light-surface-container-low';

    function productCardHtml(p) {
        const stock = Number(p.stock || 0);
        const img = productImage(p);
        const desc = p.description || 'Equipamento selecionado NexStore com garantia oficial e nota fiscal.';
        return `
            <article class="group flex h-full flex-col justify-between gap-gutter-md rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg transition-all duration-state-change ease-state-change hover:border-light-primary/60 hover:shadow-md">
                <div class="flex flex-col gap-2.5">
                    <a href="/produtos/${p.id}" class="block overflow-hidden rounded-md border border-light-surface-container-high bg-light-surface-container-low" aria-label="Ver ${escapeHtml(p.name)}">
                        <img src="${img}" alt="${escapeHtml(p.name)}" loading="lazy" class="h-44 w-full object-cover transition-transform duration-200 group-hover:scale-[1.03]">
                    </a>
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded-full bg-light-surface-container-low px-2.5 py-0.5 font-label text-label-sm font-semibold text-light-primary">${escapeHtml(p.category)}</span>
                        <span class="font-mono text-label-sm text-light-on-surface-variant">${escapeHtml(p.sku)}</span>
                    </div>
                    <h3 class="font-headline text-title-md text-light-on-surface">
                        <a href="/produtos/${p.id}" class="hover:text-light-primary">${escapeHtml(p.name)}</a>
                    </h3>
                    <p class="line-clamp-2 text-body-md text-light-on-surface-variant">${escapeHtml(desc)}</p>
                </div>

                <footer class="flex items-center justify-between gap-2 border-t border-light-surface-container-high pt-3">
                    <div class="flex flex-col">
                        <span class="font-headline text-title-lg text-light-on-surface tabular-nums">${money(p.price)}</span>
                        ${stockInlineText(stock)}
                    </div>
                    <button type="button" data-add-id="${p.id}" ${stock === 0 ? 'disabled' : ''} class="inline-flex items-center justify-center gap-1.5 rounded-full bg-light-primary px-4 py-2 font-label text-label-sm font-semibold text-light-on-primary transition-colors duration-state-change ease-state-change hover:bg-light-primary-container disabled:pointer-events-none disabled:opacity-45">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">${stock === 0 ? 'block' : 'add_shopping_cart'}</span>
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
                <button type="button" class="${chipClass(activeCategory === item.value)}" data-category="${escapeHtml(item.value)}" aria-pressed="${activeCategory === item.value}">
                    ${escapeHtml(item.label)}
                </button>
            `).join('');

            chipsContainer.querySelectorAll('button[data-category]').forEach((chip) => {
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
                grid.innerHTML = emptyBoxHtml('Erro ao carregar vitrine', escapeHtml(res.data.message || ''));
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
                grid.innerHTML = emptyBoxHtml('Nenhum produto encontrado', 'Tente ajustar os filtros de busca ou categoria.');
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
                container.innerHTML = emptyBoxHtml(
                    'Produto não encontrado',
                    'O item solicitado não existe no catálogo.<div class="mt-4"><a href="/" class="inline-flex rounded-full bg-light-primary px-5 py-2 font-label text-label-lg text-light-on-primary">Voltar para a Vitrine</a></div>'
                );
                return;
            }
            if (!res.ok) {
                container.innerHTML = emptyBoxHtml('Erro ao carregar produto', escapeHtml(res.data.message || ''));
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
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
                    <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                        <div class="overflow-hidden rounded-lg border border-light-outline-variant bg-light-surface-container-low">
                            <img src="${img}" alt="${escapeHtml(prod.name)}" class="h-96 w-full object-cover">
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-gutter-md">
                            ${specs.map(([label, val]) => `
                                <div class="rounded-md bg-light-surface-container-low p-gutter-md">
                                    <span class="block font-label text-label-sm text-light-on-surface-variant">${escapeHtml(label)}</span>
                                    <span class="font-label text-label-lg text-light-on-surface">${escapeHtml(val)}</span>
                                </div>
                            `).join('')}
                        </div>
                    </div>

                    <div class="lg:col-span-6 flex flex-col justify-between gap-gutter-lg">
                        <div class="flex flex-col gap-gutter-md">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="rounded-full bg-light-surface-container-low px-3 py-1 font-label text-label-sm font-semibold text-light-primary">${escapeHtml(prod.category)}</span>
                                    <span class="font-mono text-mono-md text-light-on-surface-variant">SKU: ${escapeHtml(prod.sku)}</span>
                                    ${inactive ? '<span class="rounded-full bg-light-surface-container px-3 py-0.5 font-label text-label-sm text-light-on-surface-variant">Inativo</span>' : ''}
                                </div>
                                ${stockBadge(stock)}
                            </div>

                            <h1 class="font-headline text-headline-lg text-light-on-surface">${escapeHtml(prod.name)}</h1>

                            <div class="font-headline text-3xl text-light-primary tabular-nums">${money(prod.price)}</div>

                            <p class="font-body text-body-lg leading-relaxed text-light-on-surface-variant">${escapeHtml(prod.description || 'Produto disponível no catálogo NexStore. Adicione ao carrinho para testar a compra transacional com validação de estoque e cupons.')}</p>
                        </div>

                        <div class="flex flex-col gap-3.5 rounded-lg border border-light-surface-container-highest bg-light-surface-container-low p-gutter-lg">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="font-label text-label-lg text-light-on-surface">Quantidade:</span>
                                <div class="inline-flex items-center gap-1 rounded-full border border-light-outline-variant bg-light-surface p-1">
                                    <button type="button" id="detailQtyMinus" aria-label="Diminuir" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-light-on-surface hover:bg-light-surface-container">
                                        <span class="material-symbols-outlined text-[18px]">remove</span>
                                    </button>
                                    <span id="detailQtyVal" class="w-8 text-center font-mono text-mono-md font-semibold tabular-nums">1</span>
                                    <button type="button" id="detailQtyPlus" aria-label="Aumentar" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-light-on-surface hover:bg-light-surface-container">
                                        <span class="material-symbols-outlined text-[18px]">add</span>
                                    </button>
                                </div>
                                <span class="text-body-md text-light-on-surface-variant">${stock} disponível(is)</span>
                            </div>

                            <div class="flex flex-wrap gap-2.5">
                                <button type="button" id="detailAddBtn" ${stock === 0 || inactive ? 'disabled' : ''} class="inline-flex flex-1 items-center justify-center gap-2 rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-5 py-3 font-label text-label-lg text-light-on-surface hover:bg-light-surface disabled:pointer-events-none disabled:opacity-45">
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add_shopping_cart</span>
                                    <span>Adicionar ao carrinho</span>
                                </button>
                                <button type="button" id="detailBuyNowBtn" ${stock === 0 || inactive ? 'disabled' : ''} class="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-light-primary px-6 py-3 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container disabled:pointer-events-none disabled:opacity-45">
                                    <span>Comprar agora</span>
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                                </button>
                            </div>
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
            el('detailAddBtn')?.addEventListener('click', () => S.addToCart(prod, qty));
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
            checkoutBtn.classList.toggle('opacity-45', cart.length === 0);
            checkoutBtn.classList.toggle('pointer-events-none', cart.length === 0);
            checkoutBtn.setAttribute('aria-disabled', String(cart.length === 0));

            if (coupon) {
                chipWrap.classList.remove('hidden');
                chipWrap.innerHTML = `
                    <span class="inline-flex items-center gap-2 rounded-full bg-light-surface-container-high px-3.5 py-1 font-mono text-label-sm font-semibold text-light-on-surface">
                        <span>${escapeHtml(coupon.code)}</span>
                        <button type="button" id="removeCouponChipBtn" aria-label="Remover cupom" class="inline-flex items-center text-light-on-surface-variant hover:text-light-error">
                            <span class="material-symbols-outlined text-[16px]">close</span>
                        </button>
                    </span>
                `;
                el('removeCouponChipBtn')?.addEventListener('click', () => {
                    S.setCoupon(null);
                    feedback.className = 'hidden';
                    render();
                });
            } else {
                chipWrap.classList.add('hidden');
                chipWrap.innerHTML = '';
            }

            if (cart.length === 0) {
                wrap.innerHTML = `
                    <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-xl shadow-sm">
                        ${emptyBoxHtml(
                            'Seu carrinho está vazio',
                            'Explore a vitrine e adicione produtos para testar cupons e checkout.<div class="mt-4"><a href="/" class="inline-flex rounded-full bg-light-primary px-6 py-2.5 font-label text-label-lg text-light-on-primary hover:bg-light-primary-container">Explorar catálogo</a></div>'
                        )}
                    </div>
                `;
                return;
            }

            wrap.innerHTML = cart.map((item) => `
                <article class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-lg rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg shadow-sm">
                    <div class="flex items-center gap-gutter-lg">
                        <a href="/produtos/${item.product_id}" class="h-24 w-24 shrink-0 overflow-hidden rounded-md border border-light-outline-variant bg-light-surface-container-low">
                            <img src="${productImage(item)}" alt="${escapeHtml(item.name)}" class="h-full w-full object-cover">
                        </a>
                        <div class="flex flex-col gap-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-light-surface-container-low px-2.5 py-0.5 font-label text-label-sm font-semibold text-light-primary">${escapeHtml(item.category || 'Produto')}</span>
                                <span class="font-mono text-label-sm text-light-on-surface-variant">${escapeHtml(item.sku)}</span>
                            </div>
                            <a href="/produtos/${item.product_id}" class="font-headline text-title-md text-light-on-surface hover:text-light-primary">${escapeHtml(item.name)}</a>
                            <span class="text-body-md text-light-on-surface-variant tabular-nums">Unitário: ${money(item.price)} • ${item.stock} disponíveis</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between sm:justify-end gap-gutter-lg">
                        <div class="inline-flex items-center gap-1 rounded-full border border-light-outline-variant bg-light-surface p-1">
                            <button type="button" data-qty-id="${item.product_id}" data-delta="-1" aria-label="Diminuir" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-light-on-surface hover:bg-light-surface-container">
                                <span class="material-symbols-outlined text-[18px]">remove</span>
                            </button>
                            <span class="w-7 text-center font-mono text-mono-md font-semibold tabular-nums">${item.quantity}</span>
                            <button type="button" data-qty-id="${item.product_id}" data-delta="1" aria-label="Aumentar" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-light-on-surface hover:bg-light-surface-container">
                                <span class="material-symbols-outlined text-[18px]">add</span>
                            </button>
                        </div>

                        <span class="w-28 text-right font-headline text-title-lg text-light-on-surface tabular-nums">${money(item.price * item.quantity)}</span>

                        <button type="button" data-remove-id="${item.product_id}" aria-label="Remover item" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-light-on-surface-variant hover:bg-light-error-container hover:text-light-on-error-container">
                            <span class="material-symbols-outlined text-[20px]">delete</span>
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
                    feedback.className = 'hidden';
                    render();
                });
            });

            wrap.querySelectorAll('[data-remove-id]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const id = Number(btn.dataset.removeId);
                    S.setCart(S.getCart().filter((i) => i.product_id !== id));
                    S.setCoupon(null);
                    feedback.className = 'hidden';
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
            if (!res.ok) {
                S.setCoupon(null);
                feedback.className = 'rounded-md bg-light-error-container px-3 py-2 text-label-sm font-medium text-light-on-error-container';
                feedback.textContent = res.data.message || `Erro HTTP ${res.status}.`;
                render();
                return;
            }
            S.setCoupon({ code: res.data.coupon?.code || code, discount: Number(res.data.discount || 0) });
            feedback.className = 'rounded-md bg-success-container px-3 py-2 text-label-sm font-medium text-on-success-container';
            feedback.textContent = res.data.message || `Cupom ${code} aplicado!`;
            render();
        }

        el('applyCouponBtn').addEventListener('click', applyCoupon);
        el('clearCartBtn').addEventListener('click', () => {
            S.setCart([]);
            S.setCoupon(null);
            feedback.className = 'hidden';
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
                <div class="flex items-center justify-between gap-gutter-md py-3 first:pt-0 last:pb-0">
                    <div class="flex items-center gap-3">
                        <img src="${productImage(i)}" alt="${escapeHtml(i.name)}" class="h-14 w-14 shrink-0 rounded-md border border-light-outline-variant object-cover bg-light-surface-container-low">
                        <div>
                            <strong class="block text-body-md font-semibold text-light-on-surface">${escapeHtml(i.name)}</strong>
                            <span class="font-mono text-label-sm text-light-on-surface-variant">${i.quantity}× ${money(i.price)}</span>
                        </div>
                    </div>
                    <strong class="font-mono text-body-md font-semibold text-light-on-surface tabular-nums">${money(i.price * i.quantity)}</strong>
                </div>
            `).join('');

            el('checkoutSubtotal').textContent = money(subtotal);
            el('checkoutDiscount').textContent = `- ${money(discount)}`;
            el('checkoutTotal').textContent = money(total);
            el('placeOrderBtnLabel').textContent = `Confirmar pedido • ${money(total)}`;

            if (coupon) {
                couponInput.value = coupon.code;
                feedback.className = 'rounded-md bg-success-container px-3 py-2 text-label-sm font-medium text-on-success-container';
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
            if (!res.ok) {
                S.setCoupon(null);
                feedback.className = 'rounded-md bg-light-error-container px-3 py-2 text-label-sm font-medium text-light-on-error-container';
                feedback.textContent = res.data.message || `Erro HTTP ${res.status}.`;
                render();
                return;
            }
            S.setCoupon({ code: res.data.coupon?.code || code, discount: Number(res.data.discount || 0) });
            feedback.className = 'rounded-md bg-success-container px-3 py-2 text-label-sm font-medium text-on-success-container';
            feedback.textContent = res.data.message || `Cupom ${code} aplicado!`;
            render();
        });

        removeBtn.addEventListener('click', () => {
            S.setCoupon(null);
            couponInput.value = '';
            feedback.className = 'hidden';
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
                listEl.innerHTML = emptyBoxHtml('Erro ao carregar pedidos', escapeHtml(res.data.message || ''));
                return;
            }

            const orders = res.data.data || [];
            const summary = res.data.summary || {};
            el('ordersKpiRevenue').textContent = money(summary.confirmed_revenue || 0);
            el('ordersKpiConfirmed').textContent = String(summary.confirmed_count || 0);
            el('ordersKpiCancelled').textContent = String(summary.cancelled_count || 0);

            if (orders.length === 0) {
                listEl.innerHTML = emptyBoxHtml(
                    'Nenhum pedido encontrado',
                    'Finalize uma compra na vitrine para aparecer aqui.<div class="mt-4"><a href="/" class="inline-flex rounded-full bg-light-primary px-6 py-2.5 font-label text-label-lg text-light-on-primary">Explorar catálogo</a></div>'
                );
                return;
            }

            listEl.innerHTML = orders.map((o) => {
                const isConfirmed = o.status === 'confirmed';
                const badge = isConfirmed
                    ? '<span class="rounded-full bg-success-container px-3 py-0.5 font-label text-label-sm font-semibold text-on-success-container">Confirmado</span>'
                    : '<span class="rounded-full bg-light-error-container px-3 py-0.5 font-label text-label-sm font-semibold text-light-on-error-container">Cancelado</span>';

                return `
                    <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg transition-shadow duration-state-change hover:shadow-md">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="/pedidos/${o.id}" class="font-headline text-title-lg text-light-primary hover:underline">Pedido #${o.id}</a>
                                    ${badge}
                                    ${o.coupon_code ? `<span class="rounded-full bg-light-surface-container-low px-2.5 py-0.5 font-mono text-label-sm font-semibold text-light-primary">${escapeHtml(o.coupon_code)}</span>` : ''}
                                </div>
                                <div class="mt-1 text-body-md text-light-on-surface-variant">${escapeHtml(o.customer_name)} · ${escapeHtml(o.customer_email)} · ${escapeHtml(o.created_at || '')}</div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="/pedidos/${o.id}" class="rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-1.5 font-label text-label-sm font-semibold text-light-on-surface hover:bg-light-surface-container-low">Ver comprovante</a>
                                ${isConfirmed ? `<button type="button" data-cancel-id="${o.id}" class="rounded-full border border-light-error/40 bg-light-surface-container-lowest px-4 py-1.5 font-label text-label-sm font-semibold text-light-error hover:bg-light-error-container hover:text-light-on-error-container">Cancelar &amp; Estornar</button>` : ''}
                            </div>
                        </div>
                        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-light-surface-container-high pt-3 text-body-md">
                            <span class="text-light-on-surface-variant tabular-nums">${(o.items || []).length} item(ns) · Subtotal: ${money(o.subtotal)} · Desconto: -${money(o.discount)}</span>
                            <strong class="font-mono text-title-md text-light-primary tabular-nums">Total: ${money(o.total)}</strong>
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

        document.querySelectorAll('#orderStatusFilter .status-chip').forEach((chip) => {
            chip.addEventListener('click', () => {
                statusFilter = chip.dataset.status;
                document.querySelectorAll('#orderStatusFilter .status-chip').forEach((c) => {
                    c.className = `status-chip ${chipClass(c.dataset.status === statusFilter)}`;
                });
                load();
            });
        });

        load();
    }

    // =========================================================================
    // PÁGINA 6: DETALHE DO PEDIDO (/pedidos/{id})
    // =========================================================================
    function initOrderDetailPage() {
        const orderId = Number(document.body.dataset.orderId || 0);
        const container = el('orderDetailContainer');
        if (new URLSearchParams(window.location.search).get('created') === '1') {
            const banner = el('orderCreatedBanner');
            banner.classList.remove('hidden');
            banner.classList.add('flex');
        }

        async function load() {
            const res = await apiRequest('GET', `/api/orders/${orderId}`);
            if (res.status === 501) {
                renderNotImplemented(container, res.data.endpoint || `GET /api/orders/${orderId}`, res.data.hint);
                return;
            }
            if (res.status === 404) {
                container.innerHTML = emptyBoxHtml(
                    'Pedido não encontrado',
                    'Verifique o número informado.<div class="mt-4"><a href="/pedidos" class="inline-flex rounded-full bg-light-primary px-5 py-2 font-label text-label-lg text-light-on-primary">Ver Pedidos</a></div>'
                );
                return;
            }
            if (!res.ok) {
                container.innerHTML = emptyBoxHtml('Erro ao carregar pedido', escapeHtml(res.data.message || ''));
                return;
            }

            const o = res.data.data;
            const isConfirmed = o.status === 'confirmed';
            el('orderBreadcrumb').textContent = `#${o.id}`;
            document.title = `Pedido #${o.id} — NexStore`;

            container.innerHTML = `
                <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h1 class="font-headline text-headline-md text-light-on-surface">Pedido #${o.id}</h1>
                            ${isConfirmed
                                ? '<span class="rounded-full bg-success-container px-3 py-0.5 font-label text-label-sm font-semibold text-on-success-container">Confirmado</span>'
                                : '<span class="rounded-full bg-light-error-container px-3 py-0.5 font-label text-label-sm font-semibold text-light-on-error-container">Cancelado</span>'}
                        </div>
                        <p class="mt-1 text-body-md text-light-on-surface-variant">Realizado em ${escapeHtml(o.created_at || '—')}</p>
                    </div>
                    <div class="flex flex-wrap gap-2.5">
                        <a href="/pedidos" class="rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2 font-label text-label-lg text-light-on-surface hover:bg-light-surface-container-low">Voltar</a>
                        ${isConfirmed ? '<button type="button" id="detailCancelOrderBtn" class="rounded-full border border-light-error/40 bg-light-surface-container-lowest px-4 py-2 font-label text-label-lg text-light-error hover:bg-light-error-container hover:text-light-on-error-container">Cancelar &amp; Estornar</button>' : ''}
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
                    <div class="rounded-md bg-light-surface-container-low p-3.5"><span class="block text-label-sm text-light-on-surface-variant">Cliente</span><strong class="text-body-md">${escapeHtml(o.customer_name)}</strong></div>
                    <div class="rounded-md bg-light-surface-container-low p-3.5"><span class="block text-label-sm text-light-on-surface-variant">E-mail</span><strong class="text-body-md">${escapeHtml(o.customer_email)}</strong></div>
                    <div class="rounded-md bg-light-surface-container-low p-3.5"><span class="block text-label-sm text-light-on-surface-variant">Cupom aplicado</span><strong class="font-mono text-body-md">${o.coupon_code ? escapeHtml(o.coupon_code) : 'Nenhum'}</strong></div>
                    <div class="rounded-md bg-light-surface-container-low p-3.5"><span class="block text-label-sm text-light-on-surface-variant">Cancelado em</span><strong class="text-body-md">${o.cancelled_at ? escapeHtml(o.cancelled_at) : '—'}</strong></div>
                </div>

                <div class="overflow-x-auto mb-6">
                    <table class="w-full border-collapse text-left text-body-md">
                        <thead>
                            <tr class="bg-light-surface-container-low font-label text-label-sm uppercase tracking-wide text-light-on-surface-variant">
                                <th class="rounded-l-md px-3 py-3">SKU</th>
                                <th class="px-3 py-3">Produto</th>
                                <th class="px-3 py-3 text-center">Qtd</th>
                                <th class="px-3 py-3 text-right">Unitário</th>
                                <th class="rounded-r-md px-3 py-3 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-light-surface-container">
                            ${(o.items || []).map((it) => `
                                <tr class="hover:bg-light-surface-container-low/50">
                                    <td class="px-3 py-3"><code>${escapeHtml(it.sku || '')}</code></td>
                                    <td class="px-3 py-3">
                                        <div class="flex items-center gap-3">
                                            <img src="${productImage(it)}" alt="" class="h-11 w-11 shrink-0 rounded-md border border-light-outline-variant object-cover">
                                            <a href="/produtos/${it.product_id}" class="font-semibold hover:text-light-primary">${escapeHtml(it.product_name || 'Produto')}</a>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-center font-mono">${it.quantity}</td>
                                    <td class="px-3 py-3 text-right font-mono tabular-nums">${money(it.unit_price)}</td>
                                    <td class="px-3 py-3 text-right font-mono font-semibold tabular-nums">${money(it.line_total)}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>

                <dl class="ml-auto flex max-w-sm flex-col gap-2.5 rounded-md bg-light-surface-container-low p-gutter-lg">
                    <div class="flex justify-between text-body-md text-light-on-surface-variant"><dt>Subtotal</dt><dd class="font-mono font-semibold text-light-on-surface tabular-nums">${money(o.subtotal)}</dd></div>
                    <div class="flex justify-between text-body-md text-light-on-surface-variant"><dt>Desconto</dt><dd class="font-mono font-semibold text-success tabular-nums">- ${money(o.discount)}</dd></div>
                    <div class="flex justify-between border-t border-light-outline-variant pt-2.5"><dt class="font-headline text-title-md">Total</dt><dd class="font-mono text-title-lg font-bold text-light-primary tabular-nums">${money(o.total)}</dd></div>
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
                tbody.innerHTML = `<tr><td colspan="7" class="py-4">${emptyBoxHtml('Endpoint ainda não implementado (HTTP 501)', 'Implemente <code>GET /api/products?include_inactive=1</code> no back-end PHP.')}</td></tr>`;
                return;
            }
            if (!res.ok) {
                tbody.innerHTML = `<tr><td colspan="7" class="py-4">${emptyBoxHtml('Erro ao carregar produtos', escapeHtml(res.data.message || ''))}</td></tr>`;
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
                const stockTone = stock === 0
                    ? 'bg-light-error-container text-light-on-error-container'
                    : stock <= lowStockThreshold
                        ? 'bg-warning-container text-on-warning-container'
                        : 'bg-success-container text-on-success-container';

                return `
                    <tr class="hover:bg-light-surface-container-low/50">
                        <td class="px-3 py-3"><code>${escapeHtml(p.sku)}</code></td>
                        <td class="px-3 py-3">
                            <div class="flex items-center gap-3">
                                <img src="${productImage(p)}" alt="" class="h-11 w-11 shrink-0 rounded-md border border-light-outline-variant object-cover">
                                <a href="/produtos/${p.id}" class="font-semibold hover:text-light-primary">${escapeHtml(p.name)}</a>
                            </div>
                        </td>
                        <td class="px-3 py-3"><span class="rounded-full bg-light-surface-container-low px-2.5 py-0.5 font-label text-label-sm font-semibold text-light-primary">${escapeHtml(p.category)}</span></td>
                        <td class="px-3 py-3 text-right font-mono tabular-nums">${money(p.price)}</td>
                        <td class="px-3 py-3 text-center"><span class="inline-flex rounded-full px-2.5 py-0.5 font-label text-label-sm font-semibold ${stockTone}">${stock} un.</span></td>
                        <td class="px-3 py-3 text-center">${p.active
                            ? '<span class="inline-flex rounded-full bg-light-surface-container-low px-2.5 py-0.5 font-label text-label-sm font-semibold text-light-primary">Ativo</span>'
                            : '<span class="inline-flex rounded-full bg-light-surface-container px-2.5 py-0.5 font-label text-label-sm text-light-on-surface-variant">Inativo</span>'}</td>
                        <td class="px-3 py-3 text-right">
                            <button type="button" data-adjust-id="${p.id}" class="rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-3.5 py-1.5 font-label text-label-sm font-semibold text-light-on-surface hover:bg-light-surface-container-low">Ajustar estoque</button>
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
                grid.innerHTML = emptyBoxHtml('Erro ao carregar cupons', escapeHtml(res.data.message || ''));
                return;
            }

            const coupons = res.data.data || [];
            grid.innerHTML = coupons.map((c) => {
                const valLabel = c.type === 'percentage' ? `${Number(c.value)}% OFF` : `${money(c.value)} OFF`;
                const isExpired = c.expires_at && new Date(c.expires_at.replace(' ', 'T')) < new Date();
                const isExhausted = c.max_uses !== null && Number(c.used_count) >= Number(c.max_uses);
                let badge = '<span class="rounded-full bg-success-container px-2.5 py-0.5 font-label text-label-sm font-semibold text-on-success-container">Válido</span>';
                if (!c.active) badge = '<span class="rounded-full bg-light-surface-container px-2.5 py-0.5 font-label text-label-sm text-light-on-surface-variant">Inativo</span>';
                else if (isExpired) badge = '<span class="rounded-full bg-light-error-container px-2.5 py-0.5 font-label text-label-sm font-semibold text-light-on-error-container">Expirado</span>';
                else if (isExhausted) badge = '<span class="rounded-full bg-warning-container px-2.5 py-0.5 font-label text-label-sm font-semibold text-on-warning-container">Esgotado</span>';

                return `
                    <article class="flex flex-col justify-between gap-3 rounded-lg border-2 border-dashed border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg transition-all duration-state-change hover:border-light-primary hover:shadow-md">
                        <div class="flex flex-col gap-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-title-md font-semibold tracking-wider text-light-primary">${escapeHtml(c.code)}</span>
                                ${badge}
                            </div>
                            <div class="font-headline text-headline-md text-light-on-surface">${valLabel}</div>
                            <ul class="list-disc pl-5 text-body-md text-light-on-surface-variant space-y-1">
                                <li>Pedido mínimo: ${money(c.min_order_value)}</li>
                                <li>Usos: ${c.used_count} / ${c.max_uses === null ? 'ilimitado' : c.max_uses}</li>
                                <li>Validade: ${c.expires_at ? escapeHtml(c.expires_at) : 'Sem expiração'}</li>
                            </ul>
                        </div>
                        <a href="/carrinho?coupon=${encodeURIComponent(c.code)}" class="inline-flex items-center justify-center rounded-full border border-light-outline-variant bg-light-surface-container-lowest px-4 py-2 font-label text-label-sm font-semibold text-light-on-surface hover:bg-light-surface-container-low">Usar no carrinho →</a>
                    </article>
                `;
            }).join('');
        }

        el('couponsReload').addEventListener('click', load);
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
