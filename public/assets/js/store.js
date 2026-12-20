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
        const borderColors = {
            success: 'border-l-emerald-400',
            warning: 'border-l-amber-400',
            error: 'border-l-red-400',
            info: 'border-l-light-on-primary-container',
        };
        const toast = document.createElement('div');
        toast.className = `toast-enter rounded-md border-l-4 ${borderColors[type] || borderColors.info} bg-light-on-surface px-4 py-3 text-label-sm font-medium text-white shadow-xl`;
        toast.textContent = message;
        container.appendChild(toast);
        setTimeout(() => toast.remove(), 4200);
    }

    function showBanner(title, message, variant = 'info') {
        const banner = el('envBanner');
        if (!banner) return;
        const variants = {
            info: 'border-light-outline-variant bg-light-surface-container-low text-light-on-surface',
            warning: 'border-amber-300 bg-warning-container text-on-warning-container',
            error: 'border-light-error bg-light-error-container text-light-on-error-container',
        };
        banner.className = `flex flex-wrap items-center justify-between gap-gutter-md rounded-md border px-4 py-3 text-body-md ${variants[variant] || variants.info}`;
        el('envBannerTitle').textContent = title;
        el('envBannerMessage').textContent = message;
    }

    function hideBanner() {
        const banner = el('envBanner');
        if (banner) banner.className = 'hidden';
    }

    function updateHttpBar(method, url, status, ms) {
        if (!el('httpMethod')) return;
        el('httpMethod').textContent = method;
        el('httpUrl').textContent = url;
        const statusEl = el('httpStatus');
        statusEl.textContent = String(status);
        let badgeTone = 'bg-light-surface-container text-light-on-surface-variant';
        if (status >= 200 && status < 300) badgeTone = 'bg-success-container text-on-success-container';
        else if (status >= 400 && status < 500) badgeTone = 'bg-warning-container text-on-warning-container';
        else if (status >= 500) badgeTone = 'bg-light-error-container text-light-on-error-container';
        statusEl.className = `rounded-full px-2.5 py-0.5 font-mono font-semibold ${badgeTone}`;
        el('httpTime').textContent = `${ms} ms`;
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
        if (s === 0) return '<span class="inline-flex items-center rounded-full bg-light-error-container px-3 py-0.5 font-label text-label-sm font-semibold text-light-on-error-container">Esgotado</span>';
        if (s <= lowStockThreshold) return `<span class="inline-flex items-center rounded-full bg-warning-container px-3 py-0.5 font-label text-label-sm font-semibold text-on-warning-container">Últimas ${s} un.</span>`;
        return `<span class="inline-flex items-center rounded-full bg-success-container px-3 py-0.5 font-label text-label-sm font-semibold text-on-success-container">${s} em estoque</span>`;
    }

    function stockInlineText(stock) {
        const s = Number(stock || 0);
        if (s === 0) return '<span class="font-label text-label-sm font-semibold text-light-error">Esgotado</span>';
        if (s <= lowStockThreshold) return `<span class="font-label text-label-sm font-semibold text-warning">Restam ${s} un.</span>`;
        return `<span class="font-label text-label-sm font-semibold text-success">${s} em estoque</span>`;
    }

    function emptyBoxHtml(title, bodyHtml) {
        return `
            <div class="col-span-full rounded-lg border border-dashed border-light-outline-variant bg-light-surface-container-low p-8 text-center text-light-on-surface-variant">
                <strong class="mb-1.5 block font-headline text-title-md text-light-on-surface">${title}</strong>
                <div class="text-body-md leading-relaxed">${bodyHtml}</div>
            </div>
        `;
    }

    function renderNotImplemented(container, endpoint, hint) {
        container.innerHTML = emptyBoxHtml(
            'Endpoint ainda não implementado (HTTP 501)',
            `Implemente <code>${escapeHtml(endpoint)}</code> no back-end PHP.<br>${escapeHtml(hint || 'Consulte o contrato completo no README.md.')}`
        );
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
        const dot = el('healthBadgeDot');
        const text = el('healthBadgeText');
        if (!dot || !text) return;

        const res = await fetch('/api/health', { headers: { Accept: 'application/json' } })
            .then(async (r) => ({ ok: r.ok, data: await r.json() }))
            .catch(() => ({ ok: false, data: null }));

        if (!res.ok || !res.data) {
            dot.className = 'h-2 w-2 rounded-full bg-light-error';
            text.textContent = 'API offline';
            return;
        }

        if (res.data.status === 'ok') {
            dot.className = 'h-2 w-2 rounded-full bg-success';
            text.textContent = 'Slim 4 · MySQL OK';
            hideBanner();
        } else {
            dot.className = 'h-2 w-2 rounded-full bg-warning';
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
        stockBadge,
        stockInlineText,
        emptyBoxHtml,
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
