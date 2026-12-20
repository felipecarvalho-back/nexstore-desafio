# NexStore — Desafio Técnico PHP Pleno (Slim 4 + Multipáginas)

Bem-vindo ao desafio **NexStore**! Este repositório entrega um **mini e-commerce multipáginas completo** usando **Slim Framework 4 (`slim/slim` + `slim/psr7`)**, **Composer (PSR-4)**, **MySQL via PDO** e um front-end que funciona tanto **Sem Preview (API Real)** quanto **Com Preview (Demo persistido no navegador)**.

Seu objetivo é **implementar os 9 endpoints REST restantes** (o `GET /api/health` e todas as 8 páginas web já estão prontas).

---

## 🌐 Páginas do Mini E-commerce

| Rota | Área | Descrição |
| --- | --- | --- |
| `/` | Loja | **Vitrine** com hero promocional, busca, categoria, ordenação e filtro de estoque |
| `/produtos/{id}` | Loja | **Detalhes do produto** com descrição, estoque, quantidade, comprar agora e relacionados |
| `/carrinho` | Loja | **Carrinho de compras** com ajuste de quantidades e validação de cupom |
| `/checkout` | Loja | **Finalização de pedido** com resumo e envio transacional (`POST /api/orders`) |
| `/pedidos` | Loja | **Histórico de pedidos** com KPIs, filtros e cancelamento com estorno |
| `/pedidos/{id}` | Loja | **Comprovante do pedido** com tabela de itens, cupom, datas e cancelamento |
| `/admin/produtos` | Admin | **Gestão de produtos e estoque** com modais de cadastro e movimentação |
| `/admin/cupons` | Admin | **Cupons de desconto** com status e atalho para testar no carrinho |

### Sem Preview vs. Com Preview
No topo direito (e no rodapé) você pode alternar livremente entre:
- **Sem Preview (`?preview=0`):** consome diretamente os endpoints PHP/MySQL em `/api/*`. Endpoints ainda não implementados retornam `HTTP 501`.
- **Com Preview (`?preview=1`):** simula todos os 10 endpoints no navegador usando `localStorage`, permitindo navegar por todas as páginas, comprar, aplicar cupons, criar produtos, ajustar estoque e cancelar pedidos com persistência. Use o botão **Resetar Preview** para voltar aos dados iniciais.

---

## 🗂️ Estrutura do Projeto

```text
desafio/
├── bootstrap/
│   └── app.php                   # Autoload Composer, .env (phpdotenv) e timezone
├── config/
│   ├── app.php                   # Nome da app, debug, timezone, limite de estoque baixo
│   ├── database.php              # Configuração PDO MySQL via .env
│   └── routes.php                # Rotas Web e grupo /api/* no Slim 4
├── database/
│   ├── schema.sql                # DDL MySQL (5 tabelas InnoDB)
│   ├── seeds.sql                 # Dados iniciais (8 produtos c/ descrição, 5 cupons, 2 pedidos)
│   └── setup.php                 # Cria banco, schema e aplica seeds (--fresh recria tudo)
├── public/
│   ├── assets/css/styles.css     # Estilo completo do e-commerce multipáginas
│   ├── assets/js/store.js        # Estado compartilhado, carrinho, Preview (localStorage) e HTTP inspector
│   ├── assets/js/pages.js        # Lógica específica de cada uma das 8 páginas
│   ├── .htaccess                 # Rewrite para Apache
│   ├── index.php                 # Bootstrap do Slim 4 (middlewares + error handler JSON/HTML)
│   └── router.php                # Router para o servidor embutido do PHP
├── scripts/
│   └── check_env.php             # Diagnóstico do ambiente (composer check)
├── src/
│   ├── Controllers/
│   │   ├── PageController.php    # ✅ JÁ IMPLEMENTADO (8 páginas web)
│   │   ├── HealthController.php  # ✅ JÁ IMPLEMENTADO (GET /api/health)
│   │   ├── ProductController.php # 🛠️ TODO: implementar (4 endpoints)
│   │   ├── CouponController.php  # 🛠️ TODO: implementar (2 endpoints)
│   │   └── OrderController.php   # 🛠️ TODO: implementar (4 endpoints)
│   ├── Core/
│   │   ├── Database.php          # Conexão PDO singleton
│   │   ├── JsonResponder.php     # Helper PSR-7 para respostas JSON e 501 stub
│   │   └── View.php              # Renderizador PHP com layout compartilhado
│   ├── Exceptions/               # Sugestão: exceções de domínio
│   ├── Repositories/             # Sugestão: camada de acesso a dados (PDO)
│   └── Services/                 # Sugestão: regras de negócio e transações
├── views/
│   ├── layouts/base.php          # Header, navbar, toggle preview, HTTP bar e footer
│   └── pages/                    # home, product_detail, cart, checkout, orders, order_detail, admin_*, not_found
├── .env.example
├── composer.json
└── README.md
```

---

## ⚙️ Pré-requisitos e Setup

1. **PHP 8.2+** com extensões `pdo`, `pdo_mysql` e `json`.
2. **Composer** instalado.
3. **MySQL 8+** em execução localmente.

```bash
# 1. Instale as dependências (Slim 4, slim/psr7, phpdotenv)
composer install

# 2. Configure suas credenciais do MySQL no arquivo .env
#    Ajuste DB_USERNAME e DB_PASSWORD conforme seu servidor local

# 3. Crie o banco, tabelas e dados iniciais (seeds)
composer db:setup

# (Opcional) Para resetar e recriar tudo do zero (inclui coluna description):
composer db:fresh

# 4. Rode o diagnóstico do ambiente
composer check

# 5. Suba o servidor embutido do PHP
composer serve
```

Acesse **`http://localhost:8000`** no navegador.

---

## 🧭 Exemplo de Controller com Slim 4 (PSR-7)

As rotas já estão registradas em [config/routes.php](file:///d:/FELIPE/Projetos/PHP/desafio/config/routes.php) e o `addBodyParsingMiddleware()` já faz o parse automático de JSON:

```php
public function store(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
{
    $body = (array) ($request->getParsedBody() ?? []);
    $query = $request->getQueryParams(); // em rotas GET

    return JsonResponder::json($response, [
        'message' => 'Criado com sucesso!',
        'data' => $created,
    ], 201);
}
```

---

## 📡 Contratos da API (10 endpoints)

### Referência já pronta
- **`GET /api/health`** — retorna status da API, framework (`Slim 4`), versão do PHP e diagnóstico do MySQL.

---

### 1. Produtos & Estoque (`ProductController`)

#### `GET /api/products`
Query params opcionais:
- `search`: busca parcial por `name` ou `sku`
- `category`: filtro exato por `category`
- `in_stock`: `1` / `true` para listar apenas `stock > 0`
- `include_inactive`: `1` / `true` para incluir `active = 0` (usado em `/admin/produtos`)
- `sort`: `newest` | `price_asc` | `price_desc` | `name_asc`

**Resposta `200 OK`:**
```json
{
  "data": [
    {
      "id": 1,
      "sku": "PER-001",
      "name": "Teclado Mecânico RGB Switch Brown",
      "category": "Periféricos",
      "description": "Layout ABNT2...",
      "price": 349.9,
      "stock": 14,
      "active": true
    }
  ],
  "categories": ["Hardware", "Mobiliário", "Monitores", "Periféricos", "Áudio"]
}
```

#### `GET /api/products/{id}`
Usado pela página `/produtos/{id}`. Retornar `404` se não existir.

**Resposta `200 OK`:**
```json
{
  "data": { "id": 1, "sku": "PER-001", "name": "...", "category": "...", "description": "...", "price": 349.9, "stock": 14, "active": true },
  "related": [ { "id": 2, "sku": "PER-002", "...": "..." } ]
}
```

#### `POST /api/products`
**Body JSON:**
```json
{
  "sku": "PER-010",
  "name": "Mousepad Speed XL",
  "category": "Periféricos",
  "description": "Base emborrachada antiderrapante...",
  "price": 89.9,
  "stock": 10
}
```
- Validar campos obrigatórios, `price > 0`, `stock >= 0` (`422`).
- Verificar unicidade de `sku` (`409` se duplicado).
- Se `stock > 0`, gravar movimentação inicial (`type = 'in'`) em `stock_movements` **na mesma transação**.
- Retornar **`201 Created`** com `{ "message": "...", "data": { ...produto } }`.

#### `PATCH /api/products/{id}/stock`
**Body JSON:**
```json
{ "type": "in", "quantity": 5, "reason": "Reposição de fornecedor" }
```
- Produto deve existir (`404`).
- `type` em `["in", "out"]`, `quantity` inteiro `> 0`, `reason` obrigatório (`422`).
- Em transação com `SELECT ... FOR UPDATE`, impedir estoque negativo em saídas (`409`).
- Atualizar `products.stock` e registrar em `stock_movements`.
- Retornar **`200 OK`** com `{ "message": "...", "data": { ...produto atualizado } }`.

---

### 2. Cupons (`CouponController`)

#### `GET /api/coupons`
Retorna `{ "data": [ ...cupons ] }` para a página `/admin/cupons`.

| Código no seed | Regra | Resultado esperado |
| --- | --- | --- |
| `BEMVINDO10` | 10% OFF, mínimo R$ 100,00 | Válido se subtotal ≥ R$ 100 |
| `DESC50` | R$ 50,00 OFF, mínimo R$ 250,00, expira em 2027 | Válido se subtotal ≥ R$ 250 |
| `ESGOTADO20` | 20% OFF, `used_count = 3`, `max_uses = 3` | Erro `422` (limite atingido) |
| `EXPIRADO15` | 15% OFF, `expires_at = 2025-01-01` | Erro `422` (cupom expirado) |
| `INATIVO25` | 25% OFF, `active = 0` | Erro `422` (cupom inativo) |

#### `POST /api/coupons/validate`
**Body JSON:** `{ "code": "BEMVINDO10", "subtotal": 350.0 }`

Validar: existência (`404`), `active = 1`, expiração, limite de usos e `subtotal >= min_order_value` (`422`). Nunca permitir desconto maior que o `subtotal`.

**Resposta `200 OK`:**
```json
{
  "valid": true,
  "coupon": { "id": 1, "code": "BEMVINDO10", "type": "percentage", "value": 10.0 },
  "discount": 35.0,
  "total": 315.0,
  "message": "Cupom BEMVINDO10 aplicado com sucesso!"
}
```

---

### 3. Pedidos (`OrderController`)

#### `GET /api/orders`
Query param opcional: `status=confirmed|cancelled`.
Retorna `{ "data": [ ...pedidos com items e coupon_code ], "summary": { "confirmed_count": 1, "cancelled_count": 1, "confirmed_revenue": 529.8 } }`.

#### `GET /api/orders/{id}`
Usado pela página `/pedidos/{id}`. Retornar `404` se não existir, ou **`200 OK`** com `{ "data": { ...pedido completo com items } }`.

#### `POST /api/orders`
**Body JSON:**
```json
{
  "customer_name": "João Silva",
  "customer_email": "joao@example.com",
  "coupon_code": "BEMVINDO10",
  "items": [{ "product_id": 1, "quantity": 2 }]
}
```
Regras obrigatórias (em **transação PDO única**):
- Validar nome, e-mail válido e lista não vazia de itens com `quantity > 0` (consolidar `product_id` repetido).
- Recalcular preços, desconto e total no servidor (nunca confiar no cliente).
- Buscar produtos com `SELECT ... FOR UPDATE` ordenados por `id` (evita deadlocks).
- Validar existência, `active = 1` e estoque suficiente (`409` / `422` + `rollBack`).
- Revalidar cupom dentro da transação com `FOR UPDATE` e incrementar `used_count`.
- Inserir em `orders`, `order_items`, atualizar `products.stock` e gravar `stock_movements` (`type = 'out'`).
- Retornar **`201 Created`** com `{ "message": "...", "data": { ...pedido completo } }`.

#### `POST /api/orders/{id}/cancel`
Regras obrigatórias (em **transação PDO**):
- Buscar pedido com `FOR UPDATE` (`404` se não existir).
- Se já estiver `cancelled`, retornar **`409 Conflict`** (evitar duplo estorno!).
- Atualizar `status = 'cancelled'` e `cancelled_at = NOW()`.
- Devolver cada item ao `products.stock` e registrar `stock_movements` (`type = 'reversal'`).
- *Diferencial:* decrementar `coupons.used_count` (mínimo 0) se o pedido usou cupom.
- Retornar **`200 OK`** com `{ "message": "...", "data": { ...pedido atualizado } }`.

---

## ✅ Checklist Final

- [ ] `composer db:fresh` executa sem erros (com a coluna `description`)
- [ ] `GET /api/products` com `search`, `category`, `in_stock`, `include_inactive` e `sort`
- [ ] `GET /api/products/{id}` retornando produto + até 4 relacionados (`404` se ausente)
- [ ] `POST /api/products` com SKU único (`409`) e entrada inicial em `stock_movements`
- [ ] `PATCH /api/products/{id}/stock` impedindo estoque negativo com `FOR UPDATE`
- [ ] `GET /api/coupons` e `POST /api/coupons/validate` cobrindo os 5 cenários do seed
- [ ] `GET /api/orders` com itens e `summary`
- [ ] `GET /api/orders/{id}` com comprovante completo (`404` se ausente)
- [ ] `POST /api/orders` transacional com `FOR UPDATE` e recálculo no servidor
- [ ] `POST /api/orders/{id}/cancel` idempotente com estorno de estoque
- [ ] (Bônus) Testes automatizados com PHPUnit

Bom desafio! 🚀
