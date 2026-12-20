(() => {
    'use strict';

    const STORAGE_KEYS = {
        cart: 'nexstore_cart',
        coupon: 'nexstore_coupon',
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

    function showBanner(title, message, variant = 'info') {
        const banner = el('envBanner');
        if (!banner) return;
        banner.className = `banner banner-${variant}`;
        el('envBannerTitle').textContent = title;
        el('envBannerMessage').textContent = message;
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
                <p>Implemente <code>${escapeHtml(endpoint)}</code> no back-end PHP.<br>${escapeHtml(hint || 'Consulte o contrato completo no README.md.')}</p>
            </div>
        `;
    }

    async function apiRequest(method, url, body = null) {
        const started = performance.now();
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

        if (res.data.status === 'ok') {
            badge.className = 'status-pill status-ok';
            text.textContent = 'Slim 4 · MySQL OK';
            hideBanner();
        } else {
            badge.className = 'status-pill status-warn';
            text.textContent = 'MySQL pendente';
            showBanner('Banco de dados pendente:', res.data.message, 'warning');
        }
    }

    function initChrome() {
        updateCartBadge();
        checkHealth();
        el('healthBadge')?.addEventListener('click', checkHealth);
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
