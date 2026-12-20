<div class="grid grid-cols-1 lg:grid-cols-12 overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface-container-lowest">
    <!-- Painel Lateral de Hardware & Operações -->
    <section class="lg:col-span-6 flex flex-col justify-between gap-8 border-b lg:border-b-0 lg:border-r border-light-outline-variant bg-light-surface-container-low p-8 sm:p-10">
        <div class="flex items-center justify-between gap-4">
            <a href="/" class="flex items-center gap-2.5">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded bg-light-primary text-light-on-primary" aria-hidden="true">
                    <span class="material-symbols-outlined text-[18px]">storefront</span>
                </span>
                <span class="font-headline text-title-lg text-light-on-surface">NexStore</span>
            </a>

            <a href="/" class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-label text-label-sm text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_back</span>
                <span>Voltar à Loja</span>
            </a>
        </div>

        <div class="flex flex-col gap-5">
            <div class="overflow-hidden rounded-lg border border-light-outline-variant bg-light-surface-container-lowest">
                <img src="/assets/images/hero_desk_setup.jpg" alt="Backoffice NexStore" class="h-52 w-full object-cover">
            </div>

            <div class="flex flex-col gap-2">
                <span class="inline-flex self-start items-center gap-1.5 rounded-sm border border-light-outline-variant bg-light-surface-container-lowest px-2.5 py-0.5 font-mono text-[11px] uppercase tracking-wider text-light-secondary">
                    Backoffice &amp; Operações
                </span>
                <h1 class="font-headline text-headline-lg text-light-on-surface">
                    Controle de catálogo, pedidos e auditoria de estoque.
                </h1>
                <p class="text-body-md text-light-on-surface-variant">
                    Gerencie SKUs, acompanhe entradas e estornos na tabela <code>stock_movements</code> e monitore regras promocionais de cupons.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-2.5 text-center">
            <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-3">
                <strong class="block font-mono text-mono-md font-semibold text-light-on-surface">ACID</strong>
                <span class="text-label-sm text-light-on-surface-variant">Transações PDO</span>
            </div>
            <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-3">
                <strong class="block font-mono text-mono-md font-semibold text-light-on-surface">Slim 4</strong>
                <span class="text-label-sm text-light-on-surface-variant">MVC + API</span>
            </div>
            <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-3">
                <strong class="block font-mono text-mono-md font-semibold text-light-on-surface">MySQL</strong>
                <span class="text-label-sm text-light-on-surface-variant">5 Tabelas</span>
            </div>
        </div>
    </section>

    <!-- Formulário de Login -->
    <section class="lg:col-span-6 flex flex-col justify-center p-8 sm:p-12">
        <div class="mx-auto w-full max-w-md flex flex-col gap-6">
            <div>
                <h2 class="font-headline text-headline-md text-light-on-surface">Entrar no Painel</h2>
                <p class="mt-1 text-body-md text-light-on-surface-variant">
                    Informe suas credenciais administrativas para acessar o backoffice.
                </p>
            </div>

            <form method="POST" action="/login" x-data="{ showPass: false }" class="flex flex-col gap-4">
                <div>
                    <label for="loginEmail" class="mb-1.5 block font-label text-label-lg text-light-on-surface">E-mail corporativo</label>
                    <div class="relative">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-light-on-surface-variant" aria-hidden="true">mail</span>
                        <input
                            id="loginEmail"
                            name="email"
                            type="email"
                            value="admin@nexstore.com.br"
                            placeholder="admin@nexstore.com.br"
                            required
                            class="w-full rounded border border-light-outline-variant bg-light-surface py-2.5 pl-10 pr-3.5 text-body-lg text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                    </div>
                </div>

                <div>
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="loginPassword" class="font-label text-label-lg text-light-on-surface">Senha</label>
                        <span class="font-mono text-mono-md text-light-on-surface-variant">Template Front-end</span>
                    </div>
                    <div class="relative">
                        <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-light-on-surface-variant" aria-hidden="true">lock</span>
                        <input
                            id="loginPassword"
                            name="password"
                            :type="showPass ? 'text' : 'password'"
                            value="nexstore123"
                            placeholder="••••••••"
                            required
                            class="w-full rounded border border-light-outline-variant bg-light-surface py-2.5 pl-10 pr-10 text-body-lg text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                        >
                        <button
                            type="button"
                            @click="showPass = !showPass"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 inline-flex h-7 w-7 items-center justify-center rounded text-light-on-surface-variant hover:bg-light-surface-container-low"
                            aria-label="Mostrar ou ocultar senha"
                        >
                            <span class="material-symbols-outlined text-[17px]" x-text="showPass ? 'visibility_off' : 'visibility'"></span>
                        </button>
                    </div>
                </div>

                <label class="inline-flex cursor-pointer select-none items-center gap-2 text-body-md text-light-on-surface-variant">
                    <input type="checkbox" name="remember" value="1" checked class="h-4 w-4 rounded-sm border-light-outline-variant text-light-primary focus:ring-light-primary/20">
                    <span>Manter sessão ativa neste navegador</span>
                </label>

                <button type="submit" class="mt-1 inline-flex w-full items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container">
                    <span class="material-symbols-outlined text-[17px]" aria-hidden="true">login</span>
                    <span>Acessar Painel Administrativo</span>
                </button>
            </form>

            <div class="flex items-start gap-2.5 rounded-md border border-light-outline-variant bg-light-surface-container-low p-3.5 text-label-sm text-light-on-surface-variant">
                <span class="material-symbols-outlined text-[17px] text-light-secondary shrink-0" aria-hidden="true">info</span>
                <span>
                    Este template de login está pronto no front-end. Ao enviar, ele inicia uma sessão demonstrativa em <code>AuthController::login()</code> e abre <a href="/admin" class="font-medium text-light-secondary hover:underline">/admin</a> (você pode implementar autenticação real com <code>password_verify()</code> como bônus).
                </span>
            </div>
        </div>
    </section>
</div>
