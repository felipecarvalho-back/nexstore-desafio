# NexStore — Desafio Técnico PHP Pleno (Slim 4 MVC + API Tempo Real)

Bem-vindo ao desafio **NexStore**! Este repositório entrega a base completa de um **mini e-commerce multipáginas + Painel Administrativo + Tela de Login** construído com:

- **Slim Framework 4** (`slim/slim` + `slim/psr7`) em **arquitetura MVC Server-Side (`View::render`)**
- **Sessão PHP (`$_SESSION`) e Flash Messages** (padrão *Post/Redirect/Get*)
- **Endpoints JSON (`/api/*`)** dedicados a **atualizações em tempo real** (autocomplete de busca na vitrine, simulação instantânea de cupom e status do MySQL)
- **Tailwind CSS + Alpine.js** com o Design System *Crisp Hardware & Ink* (Stitch)
- **MySQL via PDO** e **Composer (PSR-4)**

Todo o **front-end (Loja, Login e Backoffice Admin)**, os **3 layouts**, o **schema/seeds MySQL** e as **rotas** já estão prontos para você implementar as regras de negócio no PHP.

---

## 🌐 Mapa de Páginas (MVC) e Rotas

### 1. Loja (Layout `views/layouts/store.php`)
| Método & Rota | Controller | Descrição |
| --- | --- | --- |
| `GET /` | `StoreController::home` | Vitrine com filtros server-side (`?search`, `?category`, `?in_stock`, `?sort`) + autocomplete em tempo real |
| `GET /produtos/{id}` | `StoreController::productDetail` | Detalhes do produto, especificações técnicas, estoque e produtos relacionados |
| `GET /carrinho` | `CartController::index` | Carrinho na `$_SESSION['cart']` com cálculo de subtotal/desconto/total |
| `POST /carrinho/adicionar` | `CartController::add` | Adiciona produto na sessão validando estoque no MySQL |
| `POST /carrinho/atualizar` | `CartController::update` | Atualiza quantidade de um item do carrinho |
| `POST /carrinho/remover` | `CartController::remove` | Remove item do carrinho |
| `POST /carrinho/limpar` | `CartController::clear` | Limpa carrinho e cupom da sessão *(já implementado)* |
| `POST /carrinho/cupom` | `CartController::applyCoupon` | Valida cupom no MySQL e salva em `$_SESSION['coupon']` |
| `POST /carrinho/cupom/remover` | `CartController::removeCoupon` | Remove cupom da sessão *(já implementado)* |
| `GET /checkout` | `OrderController::checkoutPage` | Revisão final dos itens da sessão e formulário do comprador |
| `POST /checkout` | `OrderController::store` | **Transação PDO (`SELECT ... FOR UPDATE`)**: cria pedido, baixa estoque e limpa sessão |
| `GET /pedidos` | `OrderController::index` | Histórico de pedidos com KPIs e filtro `?status=confirmed\|cancelled` |
| `GET /pedidos/{id}` | `OrderController::show` | Comprovante completo do pedido com tabela de itens |
| `POST /pedidos/{id}/cancelar` | `OrderController::cancel` | **Transação PDO**: cancela pedido e estorna estoque em `stock_movements` |

### 2. Autenticação Unificada (Layout `views/layouts/auth.php` — *Login & Cadastro*)
| Método & Rota | Controller | Descrição |
| --- | --- | --- |
| `GET /login` | `AuthController::showLogin` | Tela unificada com abas **Entrar** e **Criar conta** |
| `POST /login` | `AuthController::login` | Valida usuário na tabela `users` (`password_verify`) e redireciona conforme `role` (`admin` → `/admin`, `customer` → `/`) |
| `GET /cadastro` | `AuthController::showRegister` | Abre a tela na aba de criação de conta de cliente |
| `POST /cadastro` | `AuthController::register` | Cadastra novo cliente (`role = 'customer'`) com `password_hash()` |
| `POST /logout` | `AuthController::logout` | Encerra sessão e retorna para `/login` |

> **Usuários de seed (`database/seeds.sql`):**
> - **Admin:** `admin@nexstore.com.br` / senha: `admin123` (`role = 'admin'`)
> - **Cliente:** `ana.souza@example.com` / senha: `cliente123` (`role = 'customer'`)

### 3. Painel Administrativo (Layout `views/layouts/admin.php` com Sidebar — *Template Front-end Pronto*)
| Método & Rota | Controller | Descrição |
| --- | --- | --- |
| `GET /admin` | `AdminController::dashboard` | Dashboard com 4 KPIs, últimos pedidos e auditoria de `stock_movements` |
| `GET /admin/produtos` | `AdminController::products` | Catálogo completo (incluindo inativos) + modais de Novo Produto e Ajuste de Estoque |
| `POST /admin/produtos` | `AdminController::storeProduct` | Cadastra novo SKU e grava entrada inicial em `stock_movements` |
| `POST /admin/produtos/{id}/estoque` | `AdminController::adjustStock` | Movimenta entrada/saída com `FOR UPDATE` impedindo estoque negativo |
| `GET /admin/pedidos` | `AdminController::orders` | Visão administrativa de todos os pedidos com filtro e cancelamento |
| `GET /admin/cupons` | `AdminController::coupons` | Lista cupons promocionais + modal de Novo Cupom |
| `POST /admin/cupons` | `AdminController::storeCoupon` | *(Diferencial)* Cadastra novo cupom no MySQL |

### 4. API JSON para Tempo Real (`/api/*`)
| Método & Rota | Controller | Uso em Tempo Real |
| --- | --- | --- |
| `GET /api/health` | `Api\HealthController::show` | ✅ **Já implementado** — badge de status do MySQL na Loja e no Admin |
| `GET /api/products/search?q=...` | `Api\CatalogApiController::search` | 🛠️ Autocomplete instantâneo enquanto o cliente digita na busca da Vitrine |
| `POST /api/coupons/validate` | `Api\CouponApiController::validate` | 🛠️ Simulação instantânea de desconto sem recarregar Carrinho/Checkout |
| `PATCH /api/products/{id}/stock` | `Api\StockApiController::adjust` | 🛠️ *(Opcional)* Ajuste rápido de estoque via JSON |

---

## 🗂️ Estrutura do Projeto

```text
desafio/
├── bootstrap/
│   └── app.php                         # Autoload, .env, timezone e Session::start()
├── config/
│   ├── app.php
│   ├── database.php
│   └── routes.php                      # Rotas MVC (Loja, Login, Admin) + grupo /api/*
├── database/
│   ├── schema.sql                      # 6 tabelas InnoDB (users, products, coupons, orders, order_items, stock_movements)
│   ├── seeds.sql                       # 3 usuários (admin + clientes), 8 produtos, 5 cupons e 2 pedidos iniciais
│   └── setup.php                       # Setup e reset (--fresh) do banco MySQL
├── public/
│   ├── assets/css/styles.css           # Helpers mínimos complementares ao Tailwind
│   ├── assets/images/                  # Fotos de estúdio extraídas do Stitch
│   ├── assets/js/app.js                # ~120 linhas Alpine.js apenas para tempo real (/api/*)
│   ├── index.php                       # Bootstrap Slim 4 + Error Handler HTML/JSON
│   └── router.php
├── src/
│   ├── Controllers/
│   │   ├── Admin/AdminController.php   # Páginas e ações do Painel Administrativo
│   │   ├── Api/                        # Endpoints JSON de tempo real (Health, Search, Coupon, Stock)
│   │   ├── AuthController.php          # Login, Cadastro e Logout unificados (admin/customer)
│   │   ├── CartController.php          # Carrinho via $_SESSION
│   │   ├── OrderController.php         # Checkout e Pedidos transacionais
│   │   └── StoreController.php         # Vitrine e Detalhes do Produto
│   ├── Core/
│   │   ├── Database.php                # Conexão PDO singleton
│   │   ├── Flash.php                   # Flash messages (Post/Redirect/Get)
│   │   ├── JsonResponder.php           # Helper PSR-7 para rotas /api/*
│   │   ├── Media.php                   # Mapeamento PHP de imagens, specs e formatação BRL
│   │   ├── Session.php                 # Gerenciador de $_SESSION e contador do carrinho
│   │   └── View.php                    # Renderizador MVC com suporte aos layouts store, admin e auth
│   ├── Exceptions/
│   ├── Repositories/
│   └── Services/
└── views/
    ├── layouts/                        # store.php, admin.php (com sidebar), auth.php
    ├── partials/                       # head.php, flash.php, todo_notice.php, product_card.php
    └── pages/
        ├── store/                      # home, product_detail, cart, checkout, orders, order_detail
        ├── auth/login.php              # Tela unificada de Login e Cadastro
        ├── admin/                      # dashboard, products, orders, coupons
        └── not_found.php
```

---

## ⚙️ Como Rodar

```bash
# 1. Instalar dependências
composer install

# 2. Configurar DB_USERNAME e DB_PASSWORD no arquivo .env

# 3. Criar banco, tabelas e seeds (use db:fresh se já existia versão anterior)
composer db:setup

# 4. Verificar ambiente
composer check

# 5. Iniciar servidor local em http://localhost:8000
composer serve
```

---

## 🧠 Regras de Negócio Obrigatórias (Nível Pleno)

1. **Vitrine e Detalhes (`StoreController` + `Api\CatalogApiController`):**
   - Filtrar produtos ativos por `search` (nome ou SKU), `category`, `in_stock` e `sort` (`newest`, `price_asc`, `price_desc`, `name_asc`) usando **Prepared Statements**.
   - Reaproveitar a mesma camada de `ProductRepository` tanto no `StoreController::home()` quanto no autocomplete em tempo real `GET /api/products/search?q=...`.

2. **Carrinho e Cupons (`CartController` + `Api\CouponApiController`):**
   - Validar produto ativo e estoque disponível antes de adicionar/atualizar em `$_SESSION['cart']`.
   - Validar todas as regras do cupom (`BEMVINDO10`, `DESC50`, `ESGOTADO20`, `EXPIRADO15`, `INATIVO25`): existência, `active = 1`, `expires_at`, `used_count < max_uses` e `subtotal >= min_order_value`, limitando o desconto ao subtotal.

3. **Checkout e Cancelamento Transacional (`OrderController`):**
   - Em `POST /checkout`, abrir **transação PDO**, bloquear produtos com `SELECT ... FOR UPDATE` (ordenados por `id`), **recalcular preços sempre a partir do banco**, revalidar e incrementar `used_count` do cupom, inserir em `orders` e `order_items`, debitar `products.stock`, registrar `stock_movements` (`type = 'out'`) e limpar a sessão.
   - Em `POST /pedidos/{id}/cancelar`, abrir **transação PDO** com `FOR UPDATE`, impedir duplo cancelamento, mudar `status` para `'cancelled'`, devolver quantidades a `products.stock`, gravar `stock_movements` (`type = 'reversal'`) e decrementar `used_count` do cupom.

4. **Backoffice Administrativo (`AdminController`):**
   - Alimentar os KPIs, pedidos recentes e histórico de `stock_movements` em `GET /admin`.
   - Implementar cadastro de produto (`SKU` único + entrada inicial em `stock_movements`) e ajuste manual de estoque impedindo saldo negativo.

Bom desafio! 🚀
