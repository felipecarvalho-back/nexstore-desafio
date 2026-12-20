/**
 * NexStore — Interações leves em tempo real (Alpine.js)
 * Complementa a arquitetura MVC (View::render) consumindo os endpoints JSON /api/*.
 */
(() => {
    'use strict';

    const currencyFmt = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });

    document.addEventListener('alpine:init', () => {
        // 1. Indicador global de saúde do MySQL em tempo real (GET /api/health)
        Alpine.store('realtime', {
            health: { state: 'loading', label: 'MySQL...' },
            banner: { visible: false, title: '', message: '' },

            init() {
                this.checkHealth();
            },

            async checkHealth() {
                try {
                    const res = await fetch('/api/health', { headers: { Accept: 'application/json' } });
                    const data = await res.json();
                    if (res.ok && data.status === 'ok') {
                        this.health = { state: 'ok', label: 'MySQL OK' };
                        this.banner = { visible: false, title: '', message: '' };
                    } else {
                        this.health = { state: 'warn', label: 'MySQL pendente' };
                        this.banner = {
                            visible: true,
                            title: 'Banco de dados pendente:',
                            message: data.message || 'Configure o .env e execute composer db:setup.',
                        };
                    }
                } catch {
                    this.health = { state: 'err', label: 'API offline' };
                }
            },
        });

        // 2. Busca instantânea / autocomplete na Vitrine (GET /api/products/search?q=...)
        Alpine.data('liveSearch', (initialQuery = '') => ({
            query: initialQuery,
            results: [],
            open: false,
            loading: false,
            apiPending: false,

            formatMoney(value) {
                return currencyFmt.format(Number(value || 0));
            },

            async searchNow() {
                const term = this.query.trim();
                if (term.length < 2) {
                    this.open = false;
                    this.results = [];
                    return;
                }

                this.open = true;
                this.loading = true;
                this.apiPending = false;

                try {
                    const res = await fetch(`/api/products/search?q=${encodeURIComponent(term)}`, {
                        headers: { Accept: 'application/json' },
                    });
                    const data = await res.json().catch(() => ({}));
                    this.loading = false;

                    if (res.status === 501) {
                        this.apiPending = true;
                        this.results = [];
                        return;
                    }

                    this.results = res.ok && Array.isArray(data.data) ? data.data : [];
                } catch {
                    this.loading = false;
                    this.results = [];
                }
            },
        }));

        // 3. Simulação de cupom em tempo real no Carrinho e Checkout (POST /api/coupons/validate)
        Alpine.data('liveCoupon', (initialCode = '', subtotal = 0) => ({
            code: initialCode,
            subtotal: Number(subtotal || 0),
            feedback: { ok: false, message: '' },

            async previewCoupon() {
                const normalized = this.code.trim().toUpperCase();
                if (!normalized) {
                    this.feedback = { ok: false, message: 'Informe um código de cupom.' };
                    return;
                }

                try {
                    const res = await fetch('/api/coupons/validate', {
                        method: 'POST',
                        headers: {
                            Accept: 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ code: normalized, subtotal: this.subtotal }),
                    });
                    const data = await res.json().catch(() => ({}));

                    if (res.status === 501) {
                        this.feedback = {
                            ok: false,
                            message: 'Endpoint 501: implemente POST /api/coupons/validate para validar em tempo real.',
                        };
                        return;
                    }

                    this.feedback = {
                        ok: res.ok,
                        message: data.message || (res.ok ? 'Cupom válido!' : 'Cupom inválido.'),
                    };
                } catch {
                    this.feedback = { ok: false, message: 'Falha ao consultar API de cupons.' };
                }
            },
        }));
    });
})();
