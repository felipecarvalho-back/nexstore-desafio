<?php
/** @var string $initialTab */
$startTab = ($initialTab ?? 'login') === 'register' ? 'register' : 'login';
?>
<div
    x-data="{
        tab: '<?= $startTab ?>',
        showLoginPass: false,
        showRegisterPass: false
    }"
    class="grid grid-cols-1 lg:grid-cols-12 overflow-hidden rounded-xl border border-light-outline-variant bg-light-surface-container-lowest"
>
    <!-- Coluna Institucional -->
    <section class="lg:col-span-5 flex flex-col justify-between gap-8 border-b lg:border-b-0 lg:border-r border-light-outline-variant bg-light-surface-container-low p-7 sm:p-9">
        <div class="flex items-center justify-between gap-3">
            <a href="/" class="flex items-center gap-2.5 rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded bg-light-primary text-light-on-primary" aria-hidden="true">
                    <span class="material-symbols-outlined text-[18px]">storefront</span>
                </span>
                <span class="font-headline text-title-lg tracking-tight text-light-on-surface">NexStore</span>
            </a>

            <a href="/" class="inline-flex items-center gap-1.5 rounded border border-light-outline-variant bg-light-surface-container-lowest px-3 py-1.5 font-label text-label-sm text-light-on-surface transition-colors duration-state-change hover:border-light-outline hover:bg-light-surface">
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_back</span>
                <span>Voltar à Loja</span>
            </a>
        </div>

        <div class="flex flex-col gap-5">
            <div class="overflow-hidden rounded-lg border border-light-outline-variant bg-light-surface-container-lowest">
                <img src="/assets/images/hero_desk_setup.jpg" alt="Setup NexStore" class="h-52 w-full object-cover">
            </div>

            <div class="flex flex-col gap-2">
                <h1 class="font-headline text-headline-lg text-light-on-surface">
                    Hardware e periféricos para o seu setup.
                </h1>
                <p class="text-body-md text-light-on-surface-variant">
                    Acesse sua conta para acompanhar pedidos e finalizar compras, ou crie seu cadastro em poucos segundos.
                </p>
            </div>
        </div>

        <div class="border-t border-light-outline-variant pt-4 text-label-sm text-light-on-surface-variant">
            Garantia oficial, nota fiscal e acompanhamento completo dos seus pedidos.
        </div>
    </section>

    <!-- Coluna de Autenticação: Entrar / Criar conta -->
    <section class="lg:col-span-7 flex flex-col justify-center p-7 sm:p-11">
        <div class="mx-auto flex w-full max-w-md flex-col gap-6">
            <!-- Abas: Entrar | Criar conta -->
            <div class="grid grid-cols-2 gap-1 rounded-md border border-light-outline-variant bg-light-surface-container-low p-1" role="tablist">
                <button
                    type="button"
                    role="tab"
                    :aria-selected="tab === 'login'"
                    @click="tab = 'login'"
                    :class="tab === 'login'
                        ? 'border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-semibold'
                        : 'border-transparent text-light-on-surface-variant hover:text-light-on-surface'"
                    class="rounded border px-3 py-2 font-label text-label-lg transition-colors duration-state-change"
                >
                    Entrar
                </button>
                <button
                    type="button"
                    role="tab"
                    :aria-selected="tab === 'register'"
                    @click="tab = 'register'"
                    :class="tab === 'register'
                        ? 'border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-semibold'
                        : 'border-transparent text-light-on-surface-variant hover:text-light-on-surface'"
                    class="rounded border px-3 py-2 font-label text-label-lg transition-colors duration-state-change"
                >
                    Criar conta
                </button>
            </div>

            <!-- FORMULÁRIO 1: LOGIN (POST /login) -->
            <div x-show="tab === 'login'" class="flex flex-col gap-5">
                <div>
                    <h2 class="font-headline text-headline-md text-light-on-surface">Acesse sua conta</h2>
                    <p class="mt-1 text-body-md text-light-on-surface-variant">
                        Informe seu e-mail e senha cadastrados para continuar.
                    </p>
                </div>

                <form method="POST" action="/login" class="flex flex-col gap-4">
                    <div>
                        <label for="loginEmail" class="mb-1.5 block font-label text-label-lg text-light-on-surface">E-mail</label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-light-on-surface-variant" aria-hidden="true">mail</span>
                            <input
                                id="loginEmail"
                                name="email"
                                type="email"
                                placeholder="seu@email.com"
                                required
                                class="w-full rounded border border-light-outline-variant bg-light-surface py-2.5 pl-10 pr-3.5 text-body-lg text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="loginPassword" class="mb-1.5 block font-label text-label-lg text-light-on-surface">Senha</label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-light-on-surface-variant" aria-hidden="true">lock</span>
                            <input
                                id="loginPassword"
                                name="password"
                                :type="showLoginPass ? 'text' : 'password'"
                                placeholder="••••••••"
                                required
                                class="w-full rounded border border-light-outline-variant bg-light-surface py-2.5 pl-10 pr-10 text-body-lg text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                            >
                            <button
                                type="button"
                                @click="showLoginPass = !showLoginPass"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 inline-flex h-7 w-7 items-center justify-center rounded text-light-on-surface-variant hover:bg-light-surface-container-low"
                                aria-label="Mostrar ou ocultar senha"
                            >
                                <span class="material-symbols-outlined text-[17px]" x-text="showLoginPass ? 'visibility_off' : 'visibility'"></span>
                            </button>
                        </div>
                    </div>

                    <label class="inline-flex cursor-pointer select-none items-center gap-2 text-body-md text-light-on-surface-variant">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded-sm border-light-outline-variant text-light-primary focus:ring-light-primary/20">
                        <span>Manter conectado</span>
                    </label>

                    <button type="submit" class="mt-1 inline-flex w-full items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container">
                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">login</span>
                        <span>Entrar</span>
                    </button>
                </form>

                <p class="text-center text-body-md text-light-on-surface-variant">
                    Ainda não tem conta?
                    <button type="button" @click="tab = 'register'" class="font-medium text-light-secondary hover:underline">Cadastre-se gratuitamente</button>
                </p>
            </div>

            <!-- FORMULÁRIO 2: CADASTRO (POST /cadastro) -->
            <div x-cloak x-show="tab === 'register'" class="flex flex-col gap-5">
                <div>
                    <h2 class="font-headline text-headline-md text-light-on-surface">Criar nova conta</h2>
                    <p class="mt-1 text-body-md text-light-on-surface-variant">
                        Preencha seus dados para realizar pedidos na NexStore.
                    </p>
                </div>

                <form method="POST" action="/cadastro" class="flex flex-col gap-3.5">
                    <div>
                        <label for="registerName" class="mb-1.5 block font-label text-label-lg text-light-on-surface">Nome completo</label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-light-on-surface-variant" aria-hidden="true">person</span>
                            <input
                                id="registerName"
                                name="name"
                                type="text"
                                placeholder="Ex.: Marina Costa"
                                required
                                class="w-full rounded border border-light-outline-variant bg-light-surface py-2.5 pl-10 pr-3.5 text-body-lg text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="registerEmail" class="mb-1.5 block font-label text-label-lg text-light-on-surface">E-mail</label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-light-on-surface-variant" aria-hidden="true">mail</span>
                            <input
                                id="registerEmail"
                                name="email"
                                type="email"
                                placeholder="seu@email.com"
                                required
                                class="w-full rounded border border-light-outline-variant bg-light-surface py-2.5 pl-10 pr-3.5 text-body-lg text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                            >
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="registerPassword" class="mb-1.5 block font-label text-label-lg text-light-on-surface">Senha</label>
                            <div class="relative">
                                <input
                                    id="registerPassword"
                                    name="password"
                                    :type="showRegisterPass ? 'text' : 'password'"
                                    placeholder="Mín. 6 caracteres"
                                    minlength="6"
                                    required
                                    class="w-full rounded border border-light-outline-variant bg-light-surface py-2.5 pl-3.5 pr-9 text-body-lg text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                                >
                                <button
                                    type="button"
                                    @click="showRegisterPass = !showRegisterPass"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 inline-flex h-7 w-7 items-center justify-center rounded text-light-on-surface-variant hover:bg-light-surface-container-low"
                                    aria-label="Mostrar ou ocultar senha"
                                >
                                    <span class="material-symbols-outlined text-[16px]" x-text="showRegisterPass ? 'visibility_off' : 'visibility'"></span>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label for="registerPasswordConfirm" class="mb-1.5 block font-label text-label-lg text-light-on-surface">Confirmar senha</label>
                            <input
                                id="registerPasswordConfirm"
                                name="password_confirmation"
                                :type="showRegisterPass ? 'text' : 'password'"
                                placeholder="Repita a senha"
                                minlength="6"
                                required
                                class="w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-lg text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
                            >
                        </div>
                    </div>

                    <button type="submit" class="mt-1 inline-flex w-full items-center justify-center gap-2 rounded bg-light-primary px-5 py-2.5 font-label text-label-lg text-light-on-primary transition-colors duration-state-change hover:bg-light-primary-container">
                        <span class="material-symbols-outlined text-[17px]" aria-hidden="true">person_add</span>
                        <span>Criar conta</span>
                    </button>
                </form>

                <p class="text-center text-body-md text-light-on-surface-variant">
                    Já possui cadastro?
                    <button type="button" @click="tab = 'login'" class="font-medium text-light-secondary hover:underline">Fazer login</button>
                </p>
            </div>
        </div>
    </section>
</div>
