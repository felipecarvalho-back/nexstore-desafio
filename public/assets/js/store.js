(() => {
    'use strict';

    const STORAGE_KEYS = {
        mode: 'nexstore_mode',
        cart: 'nexstore_cart',
        coupon: 'nexstore_coupon',
        mockDb: 'nexstore_mock_db_v1',
    };

    const lowStockThreshold = Number(document.body.dataset.lowStockThreshold || 5);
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

    function defaultMockDb() {
        return {
            nextProductId: 9,
            nextOrderId: 3,
            products: [
                {
                    id: 1, sku: 'PER-001', name: 'Teclado Mecânico RGB Switch Brown', category: 'Periféricos',
                    description: 'Layout ABNT2 com switches mecânicos táteis Brown, keycaps double-shot em PBT, iluminação RGB por tecla e cabo USB-C removível.',
                    price: 349.90, stock: 14, active: true,
                },
                {
                    id: 2, sku: 'PER-002', name: 'Mouse Wireless Ergonômico 16000 DPI', category: 'Periféricos',
                    description: 'Sensor óptico de alta precisão até 16000 DPI, conexão dual-mode (2.4 GHz + Bluetooth), 70 horas de bateria e design anatômico.',
                    price: 229.90, stock: 22, active: true,
                },
                {
                    id: 3, sku: 'MON-001', name: 'Monitor IPS 27" QHD 165Hz', category: 'Monitores',
                    description: 'Painel IPS de 27 polegadas QHD (2560x1440), taxa de atualização de 165Hz, 1ms GtG, cobertura 99% sRGB e suporte ajustável em altura.',
                    price: 1699.00, stock: 2, active: true,
                },
                {
                    id: 4, sku: 'AUD-001', name: 'Headset Studio Cancelamento de Ruído', category: 'Áudio',
                    description: 'Drivers de 50mm calibrados para estúdio, cancelamento ativo de ruído híbrido, microfone boom destacável e almofadas em espuma viscoelástica.',
                    price: 489.00, stock: 8, active: true,
                },
                {
                    id: 5, sku: 'HW-001', name: 'SSD NVMe Gen4 1TB M.2', category: 'Hardware',
                    description: 'Interface PCIe 4.0 x4 com leitura sequencial de até 7000 MB/s e gravação de 5500 MB/s. Ideal para sistemas operacionais e compilação rápida.',
                    price: 429.90, stock: 0, active: true,
                },
                {
                    id: 6, sku: 'MOB-001', name: 'Cadeira Ergonômica Mesh Pro', category: 'Mobiliário',
                    description: 'Encosto em tela mesh respirável, suporte lombar dinâmico, braços 4D, pistão classe 4 e mecanismo relax com inclinação travável.',
                    price: 1299.00, stock: 5, active: true,
                },
                {
                    id: 7, sku: 'PER-003', name: 'Webcam Full HD 60fps com Microfone', category: 'Periféricos',
                    description: 'Gravação 1080p a 60fps com autofoco rápido, correção automática de luz baixa, tampa física de privacidade e microfone estéreo.',
                    price: 279.00, stock: 11, active: true,
                },
                {
                    id: 8, sku: 'HW-002', name: 'Placa de Captura USB-C 4K (Descontinuada)', category: 'Hardware',
                    description: 'Captura externa HDMI para USB-C com passthrough 4K60 HDR e baixa latência. Modelo fora de linha mantido para auditoria.',
                    price: 599.00, stock: 3, active: false,
                },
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

    function readJsonStorage(key, fallback) {
        try {
            const raw = localStorage.getItem(key);
            return raw ? JSON.parse(raw) : fallback;
        } catch {
            return fallback;
        }
    }

    function writeJsonStorage(key, value) {
        try {
            if (value === null) localStorage.removeItem(key);
            else localStorage.setItem(key, JSON.stringify(value));
        } catch {
            // Ignora indisponibilidade de storage
        }
    }

    // Permite alternar via query string (?preview=1 ou ?preview=0)
    const initialParams = new URLSearchParams(window.location.search);
    if (initialParams.get('preview') === '1') localStorage.setItem(STORAGE_KEYS.mode, 'mock');
    if (initialParams.get('preview') === '0') localStorage.setItem(STORAGE_KEYS.mode, 'api');

    let currentMode = localStorage.getItem(STORAGE_KEYS.mode) === 'mock' ? 'mock' : 'api';
    let lastHealth = null;
    const modeListeners = [];

    function getMockDb() {
        let db = readJsonStorage(STORAGE_KEYS.mockDb, null);
        if (!db || !Array.isArray(db.products)) {
            db = defaultMockDb();
            writeJsonStorage(STORAGE_KEYS.mockDb, db);
        }
        return db;
    }

    function saveMockDb(db) {
        writeJsonStorage(STORAGE_KEYS.mockDb, db);
    }

    function resetMockDb() {
        writeJsonStorage(STORAGE_KEYS.mockDb, defaultMockDb());
        setCart([]);
        setCoupon(null);
        showToast('Dados do Preview restaurados para o estado inicial.', 'info');
        notifyModeChange();
    }

    function getCart() {
        const list = readJsonStorage(STORAGE_KEYS.cart, []);
        return Array.isArray(list) ? list : [];
    }

    function setCart(items) {
        writeJsonStorage(STORAGE_KEYS.cart, items);
        updateCartBadge();
    }

    function getCartSubtotal() {
        return Number(getCart().reduce((sum, i) => sum + Number(i.price) * Number(i.quantity), 0).toFixed(2));
    }

    function updateCartBadge() {
        const badge = el('headerCartCount');
        if (!badge) return;
        const count = getCart().reduce((sum, i) => sum + Number(i.quantity || 0), 0);
        badge.textContent = String(count);
    }

    function addToCart(product, quantity = 1) {
        const qtyToAdd = Math.max(1, Math.floor(Number(quantity)));
        const stock = Number(product.stock || 0);
        if (stock <= 0) {
            showToast(`${product.name} está esgotado.`, 'warning');
            return false;
        }
        const cart = getCart();
        const existing = cart.find((i) => Number(i.product_id) === Number(product.id));
        if (existing) {
            const nextQty = existing.quantity + qtyToAdd;
            if (nextQty > stock) {
                showToast(`Estoque disponível para ${product.name}: ${stock} un.`, 'warning');
                return false;
            }
            existing.quantity = nextQty;
            existing.stock = stock;
        } else {
            if (qtyToAdd > stock) {
                showToast(`Estoque disponível: ${stock} un.`, 'warning');
                return false;
            }
            cart.push({
                product_id: Number(product.id),
                sku: product.sku,
                name: product.name,
                category: product.category,
                price: Number(product.price),
                stock,
                quantity: qtyToAdd,
            });
        }
        setCart(cart);
        setCoupon(null);
        showToast(`"${product.name}" adicionado ao carrinho.`, 'success');
        return true;
    }

    function getCoupon() {
        return readJsonStorage(STORAGE_KEYS.coupon, null);
    }

    function setCoupon(couponObj) {
        writeJsonStorage(STORAGE_KEYS.coupon, couponObj);
    }

    function showToast(message, type = 'info') {
        const container = el('toastContainer');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.textContent = message;
        container.appendChild(toast);
        setTimeout(() => toast.remove(), 4200);
    }

    function showBanner(title, message, variant = 'info', showPreviewBtn = false) {
        const banner = el('envBanner');
        if (!banner) return;
        banner.className = `banner banner-${variant}`;
        el('envBannerTitle').textContent = title;
        el('envBannerMessage').textContent = message;
        el('envBannerAction').classList.toggle('hidden', !showPreviewBtn);
        banner.classList.remove('hidden');
    }

    function hideBanner() {
        el('envBanner')?.classList.add('hidden');
    }

    function updateHttpBar(method, url, status, ms) {
        if (!el('httpMethod')) return;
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

    function categoryVisual(category) {
        const key = String(category || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        if (key.includes('perif')) {
            return {
                cls: 'cover-perifericos',
                svg: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M6 10h.01M10 10h.01M14 10h.01M18 10h.01M7 14h10"/></svg>',
            };
        }
        if (key.includes('monitor')) {
            return {
                cls: 'cover-monitores',
                svg: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>',
            };
        }
        if (key.includes('audio')) {
            return {
                cls: 'cover-audio',
                svg: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3ZM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3Z"/></svg>',
            };
        }
        if (key.includes('hard')) {
            return {
                cls: 'cover-hardware',
                svg: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"/></svg>',
            };
        }
        if (key.includes('mobil')) {
            return {
                cls: 'cover-mobiliario',
                svg: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7 11V5a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v6"/><path d="M5 11h14a2 2 0 0 1 2 2v2H3v-2a2 2 0 0 1 2-2Z"/><path d="M12 15v6M8 21h8"/></svg>',
            };
        }
        return {
            cls: 'cover-default',
            svg: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5M12 22V12"/></svg>',
        };
    }

    const SKU_IMAGE_MAP = {
        'PER-001': '/assets/images/prod_keyboard.jpg',
        'PER-002': '/assets/images/prod_mouse.jpg',
        'MON-001': '/assets/images/prod_monitor.jpg',
        'AUD-001': '/assets/images/prod_headset.jpg',
        'HW-001': '/assets/images/prod_ssd.jpg',
        'MOB-001': '/assets/images/prod_chair.jpg',
        'PER-003': '/assets/images/prod_webcam.jpg',
        'HW-002': '/assets/images/prod_dock.jpg',
    };

    const SKU_SPECS_MAP = {
        'PER-001': [['Layout', 'ABNT2'], ['Switches', 'Brown Tátil'], ['Keycaps', 'PBT Double'], ['Conexão', 'USB-C']],
        'PER-002': [['Sensor', '16000 DPI'], ['Conexão', '2.4GHz + BT'], ['Bateria', '70 horas'], ['Ergonomia', 'Destro Pro']],
        'MON-001': [['Painel', 'IPS 27"'], ['Resolução', 'QHD 1440p'], ['Taxa', '165 Hz'], ['Tempo', '1ms GtG']],
        'AUD-001': [['Drivers', '50mm Studio'], ['Cancelamento', 'ANC Híbrido'], ['Microfone', 'Destacável'], ['Espuma', 'Memory Foam']],
        'HW-001': [['Interface', 'PCIe 4.0 x4'], ['Capacidade', '1 TB'], ['Leitura', '7000 MB/s'], ['Gravação', '5500 MB/s']],
        'MOB-001': [['Encosto', 'Mesh 3D'], ['Braços', 'Ajuste 4D'], ['Pistão', 'Classe 4'], ['Suporte', 'Lombar Din.']],
        'PER-003': [['Resolução', '1080p 60fps'], ['Foco', 'Autofoco'], ['Privacidade', 'Tampa física'], ['Áudio', 'Estéreo NR']],
        'HW-002': [['Entrada', 'HDMI 4K60'], ['Saída', 'USB-C HDR'], ['Latência', 'Ultra baixa'], ['Status', 'Descontinuado']],
    };

    function productImage(product) {
        const sku = String(product?.sku || '').toUpperCase();
        if (SKU_IMAGE_MAP[sku]) return SKU_IMAGE_MAP[sku];

        const cat = String(product?.category || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        if (cat.includes('monitor')) return '/assets/images/prod_monitor.jpg';
        if (cat.includes('audio')) return '/assets/images/prod_headset.jpg';
        if (cat.includes('mobil')) return '/assets/images/prod_chair.jpg';
        if (cat.includes('hard')) return '/assets/images/prod_ssd.jpg';
        if (cat.includes('perif')) return '/assets/images/prod_keyboard.jpg';
        return '/assets/images/prod_dock.jpg';
    }

    function productSpecs(product) {
        const sku = String(product?.sku || '').toUpperCase();
        if (SKU_SPECS_MAP[sku]) return SKU_SPECS_MAP[sku];
        return [
            ['SKU', sku || '—'],
            ['Categoria', String(product?.category || 'Geral')],
            ['Garantia', '12 meses'],
            ['Envio', 'Pronta entrega'],
        ];
    }

    function stockBadge(stock) {
        const s = Number(stock || 0);
        if (s === 0) return '<span class="badge badge-danger">Esgotado</span>';
        if (s <= lowStockThreshold) return `<span class="badge badge-warn">Últimas ${s} un.</span>`;
        return `<span class="badge badge-ok">${s} em estoque</span>`;
    }

    function stockInlineText(stock) {
        const s = Number(stock || 0);
        if (s === 0) return '<span class="stock-text-out">Esgotado</span>';
        if (s <= lowStockThreshold) return `<span class="stock-text-warn">Restam ${s} un.</span>`;
        return `<span class="stock-text-ok">${s} em estoque</span>`;
    }

    function renderNotImplemented(container, endpoint, hint) {
        container.innerHTML = `
            <div class="empty-state">
                <strong>Endpoint ainda não implementado (HTTP 501)</strong>
                <p>Você está no modo <strong>Sem Preview (API Real)</strong>. Implemente <code>${escapeHtml(endpoint)}</code> no back-end PHP.<br>${escapeHtml(hint || 'Consulte o contrato completo no README.md.')}</p>
                <button type="button" class="btn btn-secondary btn-sm" data-switch-mock="1">Alternar para Com Preview (Demo)</button>
            </div>
        `;
        container.querySelector('[data-switch-mock]')?.addEventListener('click', () => setMode('mock'));
    }

    function validateMockCoupon(db, rawCode, subtotal) {
        const code = String(rawCode || '').trim().toUpperCase();
        const coupon = db.coupons.find((c) => c.code === code);
        if (!coupon) return { ok: false, status: 404, data: { valid: false, message: `Cupom "${code}" não encontrado.` } };
        if (!coupon.active) return { ok: false, status: 422, data: { valid: false, message: 'Este cupom está inativo.' } };
        if (coupon.expires_at && new Date(coupon.expires_at.replace(' ', 'T')) < new Date()) {
            return { ok: false, status: 422, data: { valid: false, message: 'Este cupom está expirado.' } };
        }
        if (coupon.max_uses !== null && Number(coupon.used_count) >= Number(coupon.max_uses)) {
            return { ok: false, status: 422, data: { valid: false, message: 'Este cupom atingiu o limite máximo de usos.' } };
        }
        if (subtotal < Number(coupon.min_order_value)) {
            return { ok: false, status: 422, data: { valid: false, message: `Valor mínimo do pedido: ${money(coupon.min_order_value)}.` } };
        }
        const rawDiscount = coupon.type === 'percentage' ? subtotal * (Number(coupon.value) / 100) : Number(coupon.value);
        const discount = Number(Math.min(subtotal, rawDiscount).toFixed(2));
        return {
            ok: true,
            status: 200,
            data: {
                valid: true,
                coupon: { id: coupon.id, code: coupon.code, type: coupon.type, value: Number(coupon.value) },
                discount,
                total: Number(Math.max(0, subtotal - discount).toFixed(2)),
                message: `Cupom ${coupon.code} aplicado! Desconto de ${money(discount)}.`,
            },
        };
    }

    function handleMockRequest(method, url, body) {
        const db = getMockDb();
        const parsed = new URL(url, window.location.origin);
        const path = parsed.pathname;

        if (method === 'GET' && path === '/api/products') {
            const search = (parsed.searchParams.get('search') || '').trim().toLowerCase();
            const category = parsed.searchParams.get('category') || '';
            const inStock = parsed.searchParams.get('in_stock') === '1';
            const includeInactive = parsed.searchParams.get('include_inactive') === '1';
            const sort = parsed.searchParams.get('sort') || 'newest';

            let list = [...db.products];
            if (!includeInactive) list = list.filter((p) => p.active);
            if (search) list = list.filter((p) => p.name.toLowerCase().includes(search) || p.sku.toLowerCase().includes(search));
            if (category) list = list.filter((p) => p.category === category);
            if (inStock) list = list.filter((p) => Number(p.stock) > 0);

            if (sort === 'price_asc') list.sort((a, b) => a.price - b.price);
            else if (sort === 'price_desc') list.sort((a, b) => b.price - a.price);
            else if (sort === 'name_asc') list.sort((a, b) => a.name.localeCompare(b.name, 'pt-BR'));
            else list.sort((a, b) => b.id - a.id);

            const categories = [...new Set(db.products.filter((p) => p.active).map((p) => p.category))].sort();
            return { ok: true, status: 200, data: { data: list, categories } };
        }

        const prodShowMatch = path.match(/^\/api\/products\/(\d+)$/);
        if (method === 'GET' && prodShowMatch) {
            const prod = db.products.find((p) => p.id === Number(prodShowMatch[1]));
            if (!prod) return { ok: false, status: 404, data: { message: 'Produto não encontrado.' } };
            const sameCat = db.products.filter((p) => p.active && p.id !== prod.id && p.category === prod.category);
            const others = db.products.filter((p) => p.active && p.id !== prod.id && p.category !== prod.category);
            return { ok: true, status: 200, data: { data: prod, related: [...sameCat, ...others].slice(0, 4) } };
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
                description: String(body.description || '').trim() || null,
                price: Number(body.price),
                stock: Math.floor(Number(body.stock)),
                active: true,
            };
            db.products.push(created);
            saveMockDb(db);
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
            saveMockDb(db);
            return { ok: true, status: 200, data: { message: 'Estoque atualizado (preview).', data: prod } };
        }

        if (method === 'GET' && path === '/api/coupons') {
            return { ok: true, status: 200, data: { data: db.coupons } };
        }

        if (method === 'POST' && path === '/api/coupons/validate') {
            return validateMockCoupon(db, body.code, Number(body.subtotal || 0));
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

        const orderShowMatch = path.match(/^\/api\/orders\/(\d+)$/);
        if (method === 'GET' && orderShowMatch) {
            const order = db.orders.find((o) => o.id === Number(orderShowMatch[1]));
            if (!order) return { ok: false, status: 404, data: { message: 'Pedido não encontrado.' } };
            return { ok: true, status: 200, data: { data: order } };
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
                orderItems.push({
                    product_id: prod.id,
                    sku: prod.sku,
                    product_name: prod.name,
                    quantity: qty,
                    unit_price: prod.price,
                    line_total: lineTotal,
                });
            }

            let discount = 0;
            let couponCode = null;
            if (body.coupon_code && String(body.coupon_code).trim() !== '') {
                const cRes = validateMockCoupon(db, body.coupon_code, subtotal);
                if (!cRes.ok) return cRes;
                discount = cRes.data.discount;
                couponCode = cRes.data.coupon.code;
                const couponObj = db.coupons.find((c) => c.code === couponCode);
                if (couponObj) couponObj.used_count += 1;
            }

            for (const item of orderItems) {
                const prod = db.products.find((p) => p.id === item.product_id);
                if (prod) prod.stock -= item.quantity;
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
            saveMockDb(db);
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
            saveMockDb(db);
            return { ok: true, status: 200, data: { message: `Pedido #${order.id} cancelado e estoque estornado (preview).`, data: order } };
        }

        return { ok: false, status: 404, data: { message: 'Rota preview não encontrada.' } };
    }

    async function apiRequest(method, url, body = null) {
        const started = performance.now();
        if (currentMode === 'mock') {
            const result = handleMockRequest(method, url, body);
            const elapsed = Math.max(1, Math.round(performance.now() - started));
            updateHttpBar(method, `[PREVIEW] ${url}`, result.status, elapsed);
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
        } catch {
            const elapsed = Math.round(performance.now() - started);
            updateHttpBar(method, url, 0, elapsed);
            return { ok: false, status: 0, data: { message: 'Falha de rede ao acessar a API PHP.' } };
        }
    }

    function syncModeUi() {
        document.querySelectorAll('.mode-btn').forEach((btn) => {
            btn.classList.toggle('active', btn.dataset.mode === currentMode);
        });
        el('resetPreviewBtn')?.classList.toggle('hidden', currentMode !== 'mock');

        if (currentMode === 'mock') {
            showBanner(
                'Modo Com Preview (Demo):',
                'Navegando com dados simulados salvos no navegador. Suas compras, produtos e cancelamentos persistem entre as páginas.',
                'info',
                false
            );
        } else if (lastHealth && lastHealth.status !== 'ok') {
            showBanner('Banco de dados pendente:', lastHealth.message, 'warning', true);
        } else {
            hideBanner();
        }
    }

    function notifyModeChange() {
        modeListeners.forEach((fn) => fn(currentMode));
    }

    function setMode(mode) {
        currentMode = mode === 'mock' ? 'mock' : 'api';
        localStorage.setItem(STORAGE_KEYS.mode, currentMode);
        syncModeUi();
        notifyModeChange();
    }

    async function checkHealth() {
        const badge = el('healthBadge');
        const text = el('healthBadgeText');
        if (!badge || !text) return;

        const res = await fetch('/api/health', { headers: { Accept: 'application/json' } })
            .then(async (r) => ({ ok: r.ok, data: await r.json() }))
            .catch(() => ({ ok: false, data: null }));

        if (!res.ok || !res.data) {
            badge.className = 'status-pill status-err';
            text.textContent = 'API offline';
            return;
        }

        lastHealth = res.data;
        if (res.data.status === 'ok') {
            badge.className = 'status-pill status-ok';
            text.textContent = 'Slim 4 · MySQL OK';
        } else {
            badge.className = 'status-pill status-warn';
            text.textContent = 'MySQL pendente';
        }
        syncModeUi();
    }

    function initChrome() {
        updateCartBadge();
        syncModeUi();
        checkHealth();

        el('healthBadge')?.addEventListener('click', checkHealth);
        el('envBannerAction')?.addEventListener('click', () => setMode('mock'));
        el('resetPreviewBtn')?.addEventListener('click', resetMockDb);
        document.querySelectorAll('.mode-btn').forEach((btn) => {
            btn.addEventListener('click', () => setMode(btn.dataset.mode));
        });
    }

    window.NexStore = {
        el,
        money,
        escapeHtml,
        lowStockThreshold,
        productImage,
        productSpecs,
        categoryVisual,
        stockBadge,
        stockInlineText,
        showToast,
        apiRequest,
        renderNotImplemented,
        getMode: () => currentMode,
        setMode,
        onModeChange: (fn) => modeListeners.push(fn),
        getCart,
        setCart,
        addToCart,
        getCartSubtotal,
        getCoupon,
        setCoupon,
        updateCartBadge,
        initChrome,
    };
})();
