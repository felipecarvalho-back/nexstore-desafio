(() => {
    'use strict';

    const lowStockThreshold = Number(document.body.dataset.lowStockThreshold || 5);

    const state = {
        mode: 'api', // 'api' | 'mock'
        activeTab: 'pos',
        orderStatusFilter: '',
        products: [],
        allProducts: [],
        categories: [],
        orders: [],
        orderSummary: { confirmed_count: 0, cancelled_count: 0, confirmed_revenue: 0 },
        coupons: [],
        cart: [],
        appliedCoupon: null,
        health: null,
        mockDb: null,
    };

    const currencyFmt = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });
    const money = (v) => currencyFmt.format(Number(v || 0));

    const el = (id) => document.getElementById(id);

    const escapeHtml = (str) =>
        String(str ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');

    function createMockDb() {
        return {
            nextProductId: 9,
            nextOrderId: 3,
            products: [
                { id: 1, sku: 'PER-001', name: 'Teclado Mecânico RGB Switch Brown', category: 'Periféricos', price: 349.90, stock: 14, active: true },
                { id: 2, sku: 'PER-002', name: 'Mouse Wireless Ergonômico 16000 DPI', category: 'Periféricos', price: 229.90, stock: 22, active: true },
                { id: 3, sku: 'MON-001', name: 'Monitor IPS 27" QHD 165Hz', category: 'Monitores', price: 1699.00, stock: 2, active: true },
                { id: 4, sku: 'AUD-001', name: 'Headset Studio Cancelamento de Ruído', category: 'Áudio', price: 489.00, stock: 8, active: true },
                { id: 5, sku: 'HW-001', name: 'SSD NVMe Gen4 1TB M.2', category: 'Hardware', price: 429.90, stock: 0, active: true },
                { id: 6, sku: 'MOB-001', name: 'Cadeira Ergonômica Mesh Pro', category: 'Mobiliário', price: 1299.00, stock: 5, active: true },
                { id: 7, sku: 'PER-003', name: 'Webcam Full HD 60fps com Microfone', category: 'Periféricos', price: 279.00, stock: 11, active: true },
                { id: 8, sku: 'HW-002', name: 'Placa de Captura USB-C 4K (Descontinuada)', category: 'Hardware', price: 599.00, stock: 3, active: false },
            ],
            coupons: [
                { id: 1, code: 'BEMVINDO10', type: 'percentage', value: 10, min_order_value: 100, max_uses: null, used_count: 0, expires_at: null, active: true },
                { id: 2, code: 'DESC50', type: 'fixed', value: 50, min_order_value: 250, max_uses: 10, used_count: 1, expires_at: '2027-12-31 23:59:59', active: true },
                { id: 3, code: 'ESGOTADO20', type: 'percentage', value: 20, min_order_value: 150, max_uses: 3, used_count: 3, expires_at: null, active: true },
                { id: 4, code: 'EXPIRADO15', type: 'percentage', value: 15, min_order_value: 50, max_uses: null, used_count: 0, expires_at: '2025-01-01 00:00:00', active: true },
                { id: 5, code: 'INATIVO25', type: 'percentage', value: 25, min_order_value: 0, max_uses: null, used_count: 0, expires_at: null, active: false },
            ],
            orders: [
                {
                    id: 1,
                    customer_name: 'Ana Carolina Souza',
                    customer_email: 'ana.souza@example.com',
                    coupon_code: 'DESC50',
                    subtotal: 579.80,
                    discount: 50.00,
                    total: 529.80,
                    status: 'confirmed',
                    created_at: new Date(Date.now() - 2 * 86400000).toISOString().slice(0, 19).replace('T', ' '),
                    cancelled_at: null,
                    items: [
                        { product_id: 1, sku: 'PER-001', product_name: 'Teclado Mecânico RGB Switch Brown', quantity: 1, unit_price: 349.90, line_total: 349.90 },
                        { product_id: 2, sku: 'PER-002', product_name: 'Mouse Wireless Ergonômico 16000 DPI', quantity: 1, unit_price: 229.90, line_total: 229.90 },
                    ],
                },
                {
                    id: 2,
                    customer_name: 'Marcos Oliveira',
                    customer_email: 'marcos.oliveira@example.com',
                    coupon_code: null,
                    subtotal: 489.00,
                    discount: 0,
                    total: 489.00,
                    status: 'cancelled',
                    created_at: new Date(Date.now() - 86400000).toISOString().slice(0, 19).replace('T', ' '),
                    cancelled_at: new Date(Date.now() - 18 * 3600000).toISOString().slice(0, 19).replace('T', ' '),
                    items: [
                        { product_id: 4, sku: 'AUD-001', product_name: 'Headset Studio Cancelamento de Ruído', quantity: 1, unit_price: 489.00, line_total: 489.00 },
                    ],
                },
            ],
        };
    }

    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.textContent = message;
        el('toastContainer').appendChild(toast);
        setTimeout(() => toast.remove(), 4200);
    }

    function showBanner(title, message, variant = 'info', showPreviewBtn = false) {
        const banner = el('envBanner');
        banner.className = `banner banner-${variant}`;
        el('envBannerTitle').textContent = title;
        el('envBannerMessage').textContent = message;
        el('envBannerAction').classList.toggle('hidden', !showPreviewBtn);
        banner.classList.remove('hidden');
    }

    function hideBanner() {
        el('envBanner').classList.add('hidden');
    }

    function updateHttpBar(method, url, status, ms) {
        el('httpMethod').textContent = method;
        el('httpUrl').textContent = url;
        const statusEl = el('httpStatus');
        statusEl.textContent = String(status);
        statusEl.className = 'http-status';
        if (status >= 200 && status < 300) statusEl.classList.add('s-2xx');
        else if (status >= 400 && status < 500) statusEl.classList.add('s-4xx');
        else if (status >= 500) statusEl.classList.add('s-5xx');
        el('httpTime').textContent = `${ms} ms`;
    }

    async function apiRequest(method, url, body = null) {
        const started = performance.now();
        if (state.mode === 'mock') {
            const result = handleMockRequest(method, url, body);
            const elapsed = Math.max(1, Math.round(performance.now() - started));
            updateHttpBar(method, `[MOCK] ${url}`, result.status, elapsed);
            return result;
        }

        const options = { method, headers: { Accept: 'application/json' } };
        if (body !== null) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(body);
        }

        try {
            const res = await fetch(url, options);
            const elapsed = Math.round(performance.now() - started);
            const data = await res.json().catch(() => ({}));
            updateHttpBar(method, url, res.status, elapsed);
            return { ok: res.ok, status: res.status, data };
        } catch (err) {
            const elapsed = Math.round(performance.now() - started);
            updateHttpBar(method, url, 0, elapsed);
            return { ok: false, status: 0, data: { message: 'Falha de rede ao acessar a API PHP.' } };
        }
    }

    function handleMockRequest(method, url, body) {
        const db = state.mockDb;
        const parsed = new URL(url, window.location.origin);
        const path = parsed.pathname;

        if (method === 'GET' && path === '/api/products') {
            const search = (parsed.searchParams.get('search') || '').trim().toLowerCase();
            const category = parsed.searchParams.get('category') || '';
            const inStock = parsed.searchParams.get('in_stock') === '1';
            const includeInactive = parsed.searchParams.get('include_inactive') === '1';

            let list = [...db.products];
            if (!includeInactive) list = list.filter((p) => p.active);
            if (search) list = list.filter((p) => p.name.toLowerCase().includes(search) || p.sku.toLowerCase().includes(search));
            if (category) list = list.filter((p) => p.category === category);
            if (inStock) list = list.filter((p) => p.stock > 0);
            const categories = [...new Set(db.products.filter((p) => p.active).map((p) => p.category))].sort();
            return { ok: true, status: 200, data: { data: list, categories } };
        }

        if (method === 'POST' && path === '/api/products') {
            const sku = String(body.sku || '').trim().toUpperCase();
            if (!sku || !body.name || !body.category || Number(body.price) <= 0 || Number(body.stock) < 0) {
                return { ok: false, status: 422, data: { message: 'Preencha todos os campos corretamente.' } };
            }
            if (db.products.some((p) => p.sku === sku)) {
                return { ok: false, status: 409, data: { message: `SKU ${sku} já está cadastrado.` } };
            }
            const created = {
                id: db.nextProductId++,
                sku,
                name: String(body.name).trim(),
                category: String(body.category).trim(),
                price: Number(body.price),
                stock: Math.floor(Number(body.stock)),
                active: true,
            };
            db.products.push(created);
            return { ok: true, status: 201, data: { message: 'Produto cadastrado (preview).', data: created } };
        }

        const stockMatch = path.match(/^\/api\/products\/(\d+)\/stock$/);
        if (method === 'PATCH' && stockMatch) {
            const prod = db.products.find((p) => p.id === Number(stockMatch[1]));
            if (!prod) return { ok: false, status: 404, data: { message: 'Produto não encontrado.' } };
            const qty = Math.floor(Number(body.quantity));
            if (qty <= 0 || !String(body.reason || '').trim()) {
                return { ok: false, status: 422, data: { message: 'Quantidade deve ser > 0 e motivo é obrigatório.' } };
            }
            if (body.type === 'out' && prod.stock - qty < 0) {
                return { ok: false, status: 409, data: { message: `Estoque insuficiente. Disponível: ${prod.stock}.` } };
            }
            prod.stock += body.type === 'in' ? qty : -qty;
            return { ok: true, status: 200, data: { message: 'Estoque atualizado (preview).', data: prod } };
        }

        if (method === 'GET' && path === '/api/coupons') {
            return { ok: true, status: 200, data: { data: db.coupons } };
        }

        if (method === 'POST' && path === '/api/coupons/validate') {
            return validateMockCoupon(body.code, Number(body.subtotal || 0));
        }

        if (method === 'GET' && path === '/api/orders') {
            const status = parsed.searchParams.get('status') || '';
            const sorted = [...db.orders].sort((a, b) => b.id - a.id);
            const filtered = status ? sorted.filter((o) => o.status === status) : sorted;
            const confirmed = db.orders.filter((o) => o.status === 'confirmed');
            const cancelled = db.orders.filter((o) => o.status === 'cancelled');
            return {
                ok: true,
                status: 200,
                data: {
                    data: filtered,
                    summary: {
                        confirmed_count: confirmed.length,
                        cancelled_count: cancelled.length,
                        confirmed_revenue: confirmed.reduce((s, o) => s + Number(o.total), 0),
                    },
                },
            };
        }

        if (method === 'POST' && path === '/api/orders') {
            if (!body.customer_name || !body.customer_email || !Array.isArray(body.items) || body.items.length === 0) {
                return { ok: false, status: 422, data: { message: 'Informe cliente e ao menos 1 item.' } };
            }
            let subtotal = 0;
            const orderItems = [];
            for (const reqItem of body.items) {
                const prod = db.products.find((p) => p.id === Number(reqItem.product_id));
                const qty = Math.floor(Number(reqItem.quantity));
                if (!prod || !prod.active) return { ok: false, status: 422, data: { message: 'Produto inválido ou inativo.' } };
                if (prod.stock < qty) return { ok: false, status: 409, data: { message: `Estoque insuficiente para ${prod.name}.` } };
                const lineTotal = Number((prod.price * qty).toFixed(2));
                subtotal += lineTotal;
                orderItems.push({ product_id: prod.id, sku: prod.sku, product_name: prod.name, quantity: qty, unit_price: prod.price, line_total: lineTotal });
            }

            let discount = 0;
            let couponCode = null;
            if (body.coupon_code && String(body.coupon_code).trim() !== '') {
                const cRes = validateMockCoupon(body.coupon_code, subtotal);
                if (!cRes.ok) return cRes;
                discount = cRes.data.discount;
                couponCode = cRes.data.coupon.code;
                const couponObj = db.coupons.find((c) => c.code === couponCode);
                if (couponObj) couponObj.used_count += 1;
            }

            for (const item of orderItems) {
                const prod = db.products.find((p) => p.id === item.product_id);
                prod.stock -= item.quantity;
            }

            const total = Number(Math.max(0, subtotal - discount).toFixed(2));
            const newOrder = {
                id: db.nextOrderId++,
                customer_name: String(body.customer_name).trim(),
                customer_email: String(body.customer_email).trim(),
                coupon_code: couponCode,
                subtotal: Number(subtotal.toFixed(2)),
                discount,
                total,
                status: 'confirmed',
                created_at: new Date().toISOString().slice(0, 19).replace('T', ' '),
                cancelled_at: null,
                items: orderItems,
            };
            db.orders.push(newOrder);
            return { ok: true, status: 201, data: { message: `Pedido #${newOrder.id} confirmado (preview)!`, data: newOrder } };
        }

        const cancelMatch = path.match(/^\/api\/orders\/(\d+)\/cancel$/);
        if (method === 'POST' && cancelMatch) {
            const order = db.orders.find((o) => o.id === Number(cancelMatch[1]));
            if (!order) return { ok: false, status: 404, data: { message: 'Pedido não encontrado.' } };
            if (order.status === 'cancelled') return { ok: false, status: 409, data: { message: 'Este pedido já foi cancelado.' } };
            order.status = 'cancelled';
            order.cancelled_at = new Date().toISOString().slice(0, 19).replace('T', ' ');
            for (const item of order.items) {
                const prod = db.products.find((p) => p.id === item.product_id);
                if (prod) prod.stock += item.quantity;
            }
            if (order.coupon_code) {
                const c = db.coupons.find((cp) => cp.code === order.coupon_code);
                if (c && c.used_count > 0) c.used_count -= 1;
            }
            return { ok: true, status: 200, data: { message: `Pedido #${order.id} cancelado e estoque estornado (preview).`, data: order } };
        }

        return { ok: false, status: 404, data: { message: 'Rota mock não encontrada.' } };
    }

    function validateMockCoupon(rawCode, subtotal) {
        const code = String(rawCode || '').trim().toUpperCase();
        const coupon = state.mockDb.coupons.find((c) => c.code === code);
        if (!coupon) return { ok: false, status: 404, data: { valid: false, message: `Cupom "${code}" não encontrado.` } };
        if (!coupon.active) return { ok: false, status: 422, data: { valid: false, message: 'Este cupom está inativo.' } };
        if (coupon.expires_at && new Date(coupon.expires_at.replace(' ', 'T')) < new Date()) {
            return { ok: false, status: 422, data: { valid: false, message: 'Este cupom está expirado.' } };
        }
        if (coupon.max_uses !== null && coupon.used_count >= coupon.max_uses) {
            return { ok: false, status: 422, data: { valid: false, message: 'Este cupom atingiu o limite máximo de usos.' } };
        }
        if (subtotal < coupon.min_order_value) {
            return { ok: false, status: 422, data: { valid: false, message: `Valor mínimo do pedido: ${money(coupon.min_order_value)}.` } };
        }
        const rawDiscount = coupon.type === 'percentage' ? subtotal * (coupon.value / 100) : coupon.value;
        const discount = Number(Math.min(subtotal, rawDiscount).toFixed(2));
        return {
            ok: true,
            status: 200,
            data: {
                valid: true,
                coupon: { id: coupon.id, code: coupon.code, type: coupon.type, value: coupon.value },
                discount,
                total: Number(Math.max(0, subtotal - discount).toFixed(2)),
                message: `Cupom ${coupon.code} aplicado! Desconto de ${money(discount)}.`,
            },
        };
    }

    async function checkHealth() {
        const badge = el('healthBadge');
        const text = el('healthBadgeText');
        const res = await fetch('/api/health', { headers: { Accept: 'application/json' } })
            .then(async (r) => ({ ok: r.ok, data: await r.json() }))
            .catch(() => ({ ok: false, data: null }));

        if (!res.ok || !res.data) {
            badge.className = 'status-pill status-err';
            text.textContent = 'API offline';
            return;
        }

        state.health = res.data;
        if (res.data.status === 'ok') {
            badge.className = 'status-pill status-ok';
            text.textContent = `PHP ${res.data.php_version} · MySQL OK`;
            if (state.mode === 'api') hideBanner();
        } else {
            badge.className = 'status-pill status-warn';
            text.textContent = 'MySQL pendente';
            if (state.mode === 'api') {
                showBanner('Banco de dados pendente:', res.data.message, 'warning', true);
            }
        }
    }

    function renderNotImplemented(container, endpoint, hint) {
        container.innerHTML = `
            <div class="empty-state">
                <strong>Endpoint ainda não implementado (HTTP 501)</strong>
                <p>Implemente <code>${escapeHtml(endpoint)}</code> no back-end PHP.<br>${escapeHtml(hint || 'Consulte o contrato completo no README.md.')}</p>
                <button type="button" class="btn btn-secondary btn-sm" data-switch-mock="1">Ver Preview Visual (Mock)</button>
            </div>
        `;
        container.querySelector('[data-switch-mock]')?.addEventListener('click', () => setMode('mock'));
    }

    function updateKpis() {
        el('kpiRevenue').textContent = money(state.orderSummary.confirmed_revenue || 0);
        el('kpiOrders').textContent = String(state.orderSummary.confirmed_count || 0);
        el('kpiOrdersFoot').textContent = `${state.orderSummary.cancelled_count || 0} cancelado(s)`;

        const active = state.allProducts.filter((p) => p.active);
        const lowStock = active.filter((p) => Number(p.stock) <= lowStockThreshold);
        el('kpiProducts').textContent = String(active.length);
        el('kpiProductsFoot').textContent = `${state.allProducts.length} no total (incluindo inativos)`;
        el('kpiLowStock').textContent = String(lowStock.length);
    }

    async function loadCatalog() {
        const params = new URLSearchParams();
        const search = el('posSearch').value.trim();
        const category = el('posCategory').value;
        if (search) params.set('search', search);
        if (category) params.set('category', category);
        if (el('posInStockOnly').checked) params.set('in_stock', '1');

        const url = '/api/products' + (params.toString() ? `?${params}` : '');
        const res = await apiRequest('GET', url);
        const grid = el('catalogGrid');

        if (res.status === 501) {
            renderNotImplemented(grid, res.data.endpoint || 'GET /api/products', res.data.hint);
            return;
        }
        if (!res.ok) {
            grid.innerHTML = `<div class="empty-state"><strong>Erro ao carregar catálogo</strong><p>${escapeHtml(res.data.message || 'Tente novamente.')}</p></div>`;
            return;
        }

        state.products = res.data.data || [];
        const cats = res.data.categories || [];
        if (cats.length > 0) {
            const current = el('posCategory').value;
            el('posCategory').innerHTML = '<option value="">Todas as categorias</option>' +
                cats.map((c) => `<option value="${escapeHtml(c)}">${escapeHtml(c)}</option>`).join('');
            el('posCategory').value = current;
        }

        if (state.products.length === 0) {
            grid.innerHTML = '<div class="empty-state"><strong>Nenhum produto encontrado</strong><p>Tente ajustar os filtros de busca ou categoria.</p></div>';
            return;
        }

        grid.innerHTML = state.products.map((p) => {
            const stock = Number(p.stock);
            const badgeClass = stock === 0 ? 'badge-danger' : stock <= lowStockThreshold ? 'badge-warn' : 'badge-ok';
            const badgeText = stock === 0 ? 'Esgotado' : `${stock} em estoque`;
            return `
                <article class="product-card">
                    <div>
                        <div class="product-top">
                            <span class="sku-tag">${escapeHtml(p.sku)}</span>
                            <span class="badge ${badgeClass}">${badgeText}</span>
                        </div>
                        <h3 class="product-name">${escapeHtml(p.name)}</h3>
                        <span class="product-cat">${escapeHtml(p.category)}</span>
                    </div>
                    <div class="product-bottom">
                        <span class="product-price">${money(p.price)}</span>
                        <button type="button" class="btn btn-primary btn-sm" data-add-cart="${p.id}" ${stock === 0 ? 'disabled' : ''}>
                            Adicionar
                        </button>
                    </div>
                </article>
            `;
        }).join('');

        grid.querySelectorAll('[data-add-cart]').forEach((btn) => {
            btn.addEventListener('click', () => addToCart(Number(btn.dataset.addCart)));
        });
    }

    async function loadAllProducts() {
        const res = await apiRequest('GET', '/api/products?include_inactive=1');
        const tbody = el('productsTableBody');

        if (res.status === 501) {
            tbody.innerHTML = `<tr><td colspan="7"><div class="empty-state"><strong>Endpoint ainda não implementado (HTTP 501)</strong><p>Implemente <code>GET /api/products?include_inactive=1</code> para gerenciar produtos e estoque.</p></div></td></tr>`;
            return;
        }
        if (!res.ok) {
            tbody.innerHTML = `<tr><td colspan="7"><div class="empty-state"><strong>Erro ao carregar produtos</strong><p>${escapeHtml(res.data.message || '')}</p></div></td></tr>`;
            return;
        }

        state.allProducts = res.data.data || [];
        updateKpis();

        tbody.innerHTML = state.allProducts.map((p) => {
            const stock = Number(p.stock);
            const stockBadge = stock === 0 ? 'badge-danger' : stock <= lowStockThreshold ? 'badge-warn' : 'badge-ok';
            return `
                <tr>
                    <td><code>${escapeHtml(p.sku)}</code></td>
                    <td><strong>${escapeHtml(p.name)}</strong></td>
                    <td>${escapeHtml(p.category)}</td>
                    <td class="right">${money(p.price)}</td>
                    <td class="center"><span class="badge ${stockBadge}">${stock} un.</span></td>
                    <td class="center">${p.active ? '<span class="badge badge-info">Ativo</span>' : '<span class="badge badge-muted">Inativo</span>'}</td>
                    <td class="right">
                        <button type="button" class="btn btn-secondary btn-sm" data-adjust-stock="${p.id}">Ajustar Estoque</button>
                    </td>
                </tr>
            `;
        }).join('');

        tbody.querySelectorAll('[data-adjust-stock]').forEach((btn) => {
            btn.addEventListener('click', () => openStockModal(Number(btn.dataset.adjustStock)));
        });
    }

    async function loadOrders() {
        const url = state.orderStatusFilter ? `/api/orders?status=${encodeURIComponent(state.orderStatusFilter)}` : '/api/orders';
        const res = await apiRequest('GET', url);
        const container = el('ordersList');

        if (res.status === 501) {
            renderNotImplemented(container, res.data.endpoint || 'GET /api/orders', res.data.hint);
            return;
        }
        if (!res.ok) {
            container.innerHTML = `<div class="empty-state"><strong>Erro ao carregar pedidos</strong><p>${escapeHtml(res.data.message || '')}</p></div>`;
            return;
        }

        state.orders = res.data.data || [];
        if (res.data.summary) state.orderSummary = res.data.summary;
        updateKpis();

        if (state.orders.length === 0) {
            container.innerHTML = '<div class="empty-state"><strong>Nenhum pedido encontrado</strong><p>Finalize uma venda na aba Novo Pedido (PDV).</p></div>';
            return;
        }

        container.innerHTML = state.orders.map((o) => {
            const isConfirmed = o.status === 'confirmed';
            const badge = isConfirmed
                ? '<span class="badge badge-ok">Confirmado</span>'
                : '<span class="badge badge-danger">Cancelado</span>';
            const itemsHtml = (o.items || []).map((it) => `
                <div class="order-item-row">
                    <span>${it.quantity}× <strong>${escapeHtml(it.product_name || it.sku)}</strong> (${money(it.unit_price)})</span>
                    <span>${money(it.line_total)}</span>
                </div>
            `).join('');

            return `
                <article class="order-card">
                    <div class="order-head">
                        <div>
                            <span class="order-id">Pedido #${o.id}</span>
                            ${badge}
                            ${o.coupon_code ? `<span class="badge badge-info" style="margin-left:6px">Cupom: ${escapeHtml(o.coupon_code)}</span>` : ''}
                            <div class="order-meta">${escapeHtml(o.customer_name)} · ${escapeHtml(o.customer_email)} · ${escapeHtml(o.created_at || '')}</div>
                        </div>
                        ${isConfirmed ? `<button type="button" class="btn btn-danger-outline btn-sm" data-cancel-order="${o.id}">Cancelar &amp; Estornar</button>` : `<span class="muted">Cancelado em ${escapeHtml(o.cancelled_at || '—')}</span>`}
                    </div>
                    <div class="order-items-mini">${itemsHtml}</div>
                    <div class="order-foot">
                        <span class="muted">Subtotal: ${money(o.subtotal)} · Desconto: -${money(o.discount)}</span>
                        <strong>Total: ${money(o.total)}</strong>
                    </div>
                </article>
            `;
        }).join('');

        container.querySelectorAll('[data-cancel-order]').forEach((btn) => {
            btn.addEventListener('click', () => cancelOrder(Number(btn.dataset.cancelOrder)));
        });
    }

    async function loadCoupons() {
        const res = await apiRequest('GET', '/api/coupons');
        const grid = el('couponsGrid');

        if (res.status === 501) {
            renderNotImplemented(grid, res.data.endpoint || 'GET /api/coupons', res.data.hint);
            return;
        }
        if (!res.ok) {
            grid.innerHTML = `<div class="empty-state"><strong>Erro ao carregar cupons</strong><p>${escapeHtml(res.data.message || '')}</p></div>`;
            return;
        }

        state.coupons = res.data.data || [];
        grid.innerHTML = state.coupons.map((c) => {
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
                    <button type="button" class="btn btn-secondary btn-sm" data-copy-coupon="${escapeHtml(c.code)}">
                        Copiar e Usar no Carrinho
                    </button>
                </article>
            `;
        }).join('');

        grid.querySelectorAll('[data-copy-coupon]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const code = btn.dataset.copyCoupon;
                navigator.clipboard?.writeText(code).catch(() => {});
                el('couponInput').value = code;
                switchTab('pos');
                showToast(`Cupom ${code} inserido no checkout!`, 'info');
            });
        });
    }

    function cartSubtotal() {
        return Number(state.cart.reduce((sum, item) => sum + item.price * item.quantity, 0).toFixed(2));
    }

    function addToCart(productId) {
        const prod = state.products.find((p) => p.id === productId) || state.allProducts.find((p) => p.id === productId);
        if (!prod) return;

        const existing = state.cart.find((i) => i.product_id === productId);
        if (existing) {
            if (existing.quantity >= Number(prod.stock)) {
                showToast(`Limite de estoque atingido para ${prod.name} (${prod.stock} un.).`, 'warning');
                return;
            }
            existing.quantity += 1;
        } else {
            state.cart.push({ product_id: prod.id, name: prod.name, sku: prod.sku, price: Number(prod.price), stock: Number(prod.stock), quantity: 1 });
        }
        invalidateCouponIfChanged();
        renderCart();
    }

    function updateCartQty(productId, delta) {
        const idx = state.cart.findIndex((i) => i.product_id === productId);
        if (idx === -1) return;
        const item = state.cart[idx];
        const nextQty = item.quantity + delta;
        if (nextQty <= 0) state.cart.splice(idx, 1);
        else if (nextQty > item.stock) {
            showToast(`Estoque disponível: ${item.stock} un.`, 'warning');
            return;
        } else item.quantity = nextQty;
        invalidateCouponIfChanged();
        renderCart();
    }

    function invalidateCouponIfChanged() {
        if (!state.appliedCoupon) return;
        state.appliedCoupon = null;
        el('couponFeedback').classList.add('hidden');
    }

    function renderCart() {
        const container = el('cartItems');
        if (state.cart.length === 0) {
            container.innerHTML = '<div class="empty-state" style="padding:18px"><strong>Carrinho vazio</strong><p>Adicione produtos do catálogo ao lado.</p></div>';
        } else {
            container.innerHTML = state.cart.map((item) => `
                <div class="cart-item">
                    <div>
                        <div class="cart-item-title">${escapeHtml(item.name)}</div>
                        <div class="cart-item-meta">${money(item.price)} · Subtotal: ${money(item.price * item.quantity)}</div>
                    </div>
                    <div class="qty-controls">
                        <button type="button" class="qty-btn" data-qty-id="${item.product_id}" data-qty-delta="-1">−</button>
                        <strong>${item.quantity}</strong>
                        <button type="button" class="qty-btn" data-qty-id="${item.product_id}" data-qty-delta="1">+</button>
                    </div>
                </div>
            `).join('');

            container.querySelectorAll('[data-qty-id]').forEach((btn) => {
                btn.addEventListener('click', () => updateCartQty(Number(btn.dataset.qtyId), Number(btn.dataset.qtyDelta)));
            });
        }

        const subtotal = cartSubtotal();
        const discount = state.appliedCoupon ? Number(state.appliedCoupon.discount || 0) : 0;
        const total = Math.max(0, subtotal - discount);

        el('summarySubtotal').textContent = money(subtotal);
        el('summaryDiscount').textContent = `- ${money(discount)}`;
        el('summaryTotal').textContent = money(total);
        el('checkoutBtn').disabled = state.cart.length === 0;
    }

    async function applyCoupon() {
        const code = el('couponInput').value.trim().toUpperCase();
        const fb = el('couponFeedback');
        if (!code) {
            showToast('Digite um código de cupom.', 'warning');
            return;
        }
        const subtotal = cartSubtotal();
        if (subtotal <= 0) {
            showToast('Adicione produtos ao carrinho antes de aplicar um cupom.', 'warning');
            return;
        }

        const res = await apiRequest('POST', '/api/coupons/validate', { code, subtotal });
        fb.classList.remove('hidden', 'ok', 'err');
        if (!res.ok) {
            state.appliedCoupon = null;
            fb.classList.add('err');
            fb.textContent = res.data.message || `Erro (${res.status}) ao validar cupom.`;
            renderCart();
            return;
        }

        state.appliedCoupon = { code: res.data.coupon?.code || code, discount: Number(res.data.discount || 0) };
        fb.classList.add('ok');
        fb.textContent = res.data.message || `Cupom ${code} aplicado!`;
        renderCart();
    }

    async function submitCheckout(e) {
        e.preventDefault();
        if (state.cart.length === 0) return;

        const payload = {
            customer_name: el('customerName').value.trim(),
            customer_email: el('customerEmail').value.trim(),
            coupon_code: state.appliedCoupon ? state.appliedCoupon.code : null,
            items: state.cart.map((i) => ({ product_id: i.product_id, quantity: i.quantity })),
        };

        const btn = el('checkoutBtn');
        btn.disabled = true;
        const res = await apiRequest('POST', '/api/orders', payload);
        btn.disabled = state.cart.length === 0;

        if (!res.ok) {
            showToast(res.data.message || `Erro HTTP ${res.status} ao finalizar pedido.`, res.status === 501 ? 'warning' : 'error');
            return;
        }

        showToast(res.data.message || 'Pedido realizado com sucesso!', 'success');
        state.cart = [];
        state.appliedCoupon = null;
        el('couponInput').value = '';
        el('couponFeedback').classList.add('hidden');
        el('checkoutForm').reset();
        renderCart();
        await Promise.all([loadCatalog(), loadAllProducts(), loadOrders(), loadCoupons()]);
    }

    function openModal(id) {
        el(id).classList.remove('hidden');
    }

    function closeModal(id) {
        el(id).classList.add('hidden');
    }

    function openStockModal(productId) {
        const prod = state.allProducts.find((p) => p.id === productId);
        if (!prod) return;
        el('stockProductId').value = String(prod.id);
        el('stockProductLabel').textContent = `${prod.sku} — ${prod.name} (estoque atual: ${prod.stock} un.)`;
        el('stockQuantity').value = '1';
        el('stockReason').value = '';
        openModal('stockModal');
    }

    async function submitNewProduct(e) {
        e.preventDefault();
        const payload = {
            sku: el('prodSku').value.trim().toUpperCase(),
            name: el('prodName').value.trim(),
            category: el('prodCategory').value.trim(),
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
        await Promise.all([loadCatalog(), loadAllProducts()]);
    }

    async function submitStockAdjustment(e) {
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
        await Promise.all([loadCatalog(), loadAllProducts()]);
    }

    async function cancelOrder(orderId) {
        if (!confirm(`Confirmar cancelamento do Pedido #${orderId} e estorno dos itens ao estoque?`)) return;
        const res = await apiRequest('POST', `/api/orders/${orderId}/cancel`);
        if (!res.ok) {
            showToast(res.data.message || `Erro HTTP ${res.status}.`, res.status === 501 ? 'warning' : 'error');
            return;
        }
        showToast(res.data.message || `Pedido #${orderId} cancelado.`, 'success');
        await Promise.all([loadCatalog(), loadAllProducts(), loadOrders(), loadCoupons()]);
    }

    function switchTab(tabName) {
        state.activeTab = tabName;
        document.querySelectorAll('.tab').forEach((t) => {
            const active = t.dataset.tab === tabName;
            t.classList.toggle('active', active);
            t.setAttribute('aria-selected', String(active));
        });
        document.querySelectorAll('.tab-panel').forEach((panel) => {
            panel.classList.toggle('active', panel.id === `tab-${tabName}`);
        });
    }

    function setMode(mode) {
        state.mode = mode;
        document.querySelectorAll('.mode-btn').forEach((btn) => btn.classList.toggle('active', btn.dataset.mode === mode));
        state.cart = [];
        state.appliedCoupon = null;
        el('couponFeedback').classList.add('hidden');
        renderCart();

        if (mode === 'mock') {
            state.mockDb = createMockDb();
            showBanner(
                'Modo Preview Visual (Mock):',
                'Você está navegando com dados simulados no navegador para ver como a interface funciona após implementar o back-end PHP.',
                'info',
                false
            );
        } else if (state.health && state.health.status !== 'ok') {
            showBanner('Banco de dados pendente:', state.health.message, 'warning', true);
        } else {
            hideBanner();
        }
        refreshAll();
    }

    async function refreshAll() {
        await Promise.all([loadCatalog(), loadAllProducts(), loadOrders(), loadCoupons()]);
    }

    function bindEvents() {
        el('healthBadge').addEventListener('click', checkHealth);
        el('envBannerAction').addEventListener('click', () => setMode('mock'));
        document.querySelectorAll('.mode-btn').forEach((btn) => btn.addEventListener('click', () => setMode(btn.dataset.mode)));
        document.querySelectorAll('.tab').forEach((btn) => btn.addEventListener('click', () => switchTab(btn.dataset.tab)));

        let searchTimer;
        el('posSearch').addEventListener('input', () => {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(loadCatalog, 220);
        });
        el('posCategory').addEventListener('change', loadCatalog);
        el('posInStockOnly').addEventListener('change', loadCatalog);
        el('posReload').addEventListener('click', loadCatalog);
        el('couponsReload').addEventListener('click', loadCoupons);

        el('clearCartBtn').addEventListener('click', () => {
            state.cart = [];
            state.appliedCoupon = null;
            el('couponFeedback').classList.add('hidden');
            renderCart();
        });
        el('applyCouponBtn').addEventListener('click', applyCoupon);
        el('checkoutForm').addEventListener('submit', submitCheckout);

        el('openNewProductBtn').addEventListener('click', () => openModal('productModal'));
        el('newProductForm').addEventListener('submit', submitNewProduct);
        el('stockForm').addEventListener('submit', submitStockAdjustment);

        document.querySelectorAll('[data-close-modal]').forEach((node) => {
            node.addEventListener('click', () => closeModal(node.dataset.closeModal));
        });

        document.querySelectorAll('#orderStatusFilter .pill').forEach((pill) => {
            pill.addEventListener('click', () => {
                document.querySelectorAll('#orderStatusFilter .pill').forEach((p) => p.classList.remove('active'));
                pill.classList.add('active');
                state.orderStatusFilter = pill.dataset.status;
                loadOrders();
            });
        });
    }

    bindEvents();
    renderCart();
    checkHealth();
    refreshAll();
})();
