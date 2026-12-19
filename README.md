# NexStore — Desafio Técnico PHP Pleno

Bem-vindo ao desafio **NexStore**! Este repositório já entrega o **front-end completo**, os **arquivos de configuração**, o **Composer (PSR-4)**, o **schema/seeds MySQL** e uma **infraestrutura HTTP enxuta** para que você foque no que importa: **implementar a API REST, as regras de negócio e o controle transacional de estoque em PHP puro com PDO**.

---

## 🎯 Objetivo do Desafio

Construir os **8 endpoints da API** de um mini e-commerce com:
- Gestão de catálogo e estoque (com histórico auditável em `stock_movements`).
- Validação completa de cupons de desconto (percentual e fixo, expiração, limite de uso, valor mínimo e status).
- Criação e cancelamento **atômico/transacional** de pedidos com bloqueio de concorrência (`SELECT ... FOR UPDATE`).

> [!TIP]
> O front-end possui um seletor **API Real / Preview Visual** no topo direito. Use **Preview Visual** para ver exatamente como a interface se comporta com dados simulados antes de implementar seus endpoints!

---

## 🗂️ Estrutura do Projeto

```text
desafio/
├── bootstrap/
│   └── app.php                  # Autoload Composer, .env (phpdotenv) e timezone
├── config/
│   ├── app.php                  # Nome da app, debug, timezone, limite de estoque baixo
│   ├── database.php             # Configuração PDO MySQL via .env
│   └── routes.php               # Registro das rotas /api/*
├── database/
│   ├── schema.sql               # DDL MySQL (5 tabelas InnoDB)
│   ├── seeds.sql                # Dados iniciais (8 produtos, 5 cupons, 2 pedidos)
│   └── setup.php                # Cria banco, schema e aplica seeds (--fresh recria tudo)
├── public/
│   ├── assets/css/styles.css    # Estilo completo do front-end
│   ├── assets/js/app.js         # Lógica do front-end + modo Preview Visual
│   ├── .htaccess                # Rewrite para Apache
│   ├── index.php                # Front Controller
│   └── router.php               # Router para o servidor embutido do PHP
├── scripts/
│   └── check_env.php            # Diagnóstico do ambiente (composer check)
├── src/
│   ├── Controllers/
│   │   ├── HealthController.php # ✅ JÁ IMPLEMENTADO (exemplo de referência)
│   │   ├── ProductController.php# 🛠️ TODO: implementar
│   │   ├── CouponController.php # 🛠️ TODO: implementar
│   │   └── OrderController.php  # 🛠️ TODO: implementar
│   ├── Core/
│   │   ├── Database.php         # Conexão PDO singleton
│   │   ├── Request.php          # Abstração da requisição HTTP/JSON
│   │   ├── Response.php         # Resposta JSON padronizada (+ 501 stub)
│   │   └── Router.php           # Roteador com params dinâmicos e catch global
│   ├── Exceptions/              # Sugestão: exceções de domínio
│   ├── Repositories/            # Sugestão: camada de acesso a dados (PDO)
│   └── Services/                # Sugestão: regras de negócio e transações
├── views/
│   └── home.php                 # Interface web completa (4 abas + modais)
├── .env.example                 # Modelo de variáveis de ambiente
├── composer.json                # PSR-4, dependências e scripts
└── README.md
```

---

## ⚙️ Pré-requisitos e Setup

1. **PHP 8.2+** com extensões `pdo`, `pdo_mysql` e `json`.
2. **Composer** instalado.
3. **MySQL 8+** em execução localmente.

### Passo a passo

```bash
# 1. Instale as dependências (se ainda não instalou)
composer install

# 2. Configure suas credenciais do MySQL no arquivo .env
#    Ajuste DB_USERNAME e DB_PASSWORD conforme seu servidor local
#    (se .env não existir, copie de .env.example)

# 3. Crie o banco, tabelas e dados iniciais (seeds)
composer db:setup

# (Opcional) Para resetar e recriar tudo do zero:
composer db:fresh

# 4. Rode o diagnóstico do ambiente
composer check

# 5. Suba o servidor embutido do PHP
composer serve
```

Acesse **`http://localhost:8000`** no navegador.

---

## 🗄️ Modelo de Banco de Dados (MySQL)

| Tabela | Descrição |
| --- | --- |
| `products` | Catálogo de produtos (`sku` único, `price`, `stock`, `active`) |
| `coupons` | Regras de desconto (`code` único, `type`, `value`, `min_order_value`, `max_uses`, `used_count`, `expires_at`, `active`) |
| `orders` | Cabeçalho do pedido (`customer_name`, `customer_email`, `coupon_id`, `subtotal`, `discount`, `total`, `status`, `cancelled_at`) |
| `order_items` | Itens comprados no pedido (`unit_price` congelado no momento da compra e `line_total`) |
| `stock_movements` | Auditoria de movimentações (`in`, `out`, `reversal`, `order_id`, `reason`) |

### Cupons já cadastrados no seed para testar todas as regras

| Código | Regra | Resultado esperado |
| --- | --- | --- |
| `BEMVINDO10` | 10% OFF, mínimo R$ 100,00 | Válido se subtotal ≥ R$ 100 |
| `DESC50` | R$ 50,00 OFF, mínimo R$ 250,00, expira em 2027 | Válido se subtotal ≥ R$ 250 |
| `ESGOTADO20` | 20% OFF, `used_count = 3`, `max_uses = 3` | Erro `422` (limite atingido) |
| `EXPIRADO15` | 15% OFF, `expires_at = 2025-01-01` | Erro `422` (cupom expirado) |
| `INATIVO25` | 25% OFF, `active = 0` | Erro `422` (cupom inativo) |

---

## 📡 Contratos da API

### Referência já pronta
- **`GET /api/health`** — retorna status da API, versão do PHP e diagnóstico do MySQL.

---

### 1. Produtos & Estoque (`ProductController`)

#### `GET /api/products`
Query params opcionais:
- `search`: busca parcial por `name` ou `sku`
- `category`: filtro exato por `category`
- `in_stock`: `1` / `true` para retornar apenas `stock > 0`
- `include_inactive`: `1` / `true` para incluir `active = 0`

**Resposta `200 OK`:**
```json
{
  "data": [
    {
      "id": 1,
      "sku": "PER-001",
      "name": "Teclado Mecânico RGB Switch Brown",
      "category": "Periféricos",
      "price": 349.9,
      "stock": 14,
      "active": true
    }
  ],
  "categories": ["Hardware", "Mobiliário", "Monitores", "Periféricos", "Áudio"]
}
```

#### `POST /api/products`
**Body JSON:**
```json
{
  "sku": "PER-010",
  "name": "Mousepad Speed XL",
  "category": "Periféricos",
  "price": 89.9,
  "stock": 10
}
```
- Validar campos obrigatórios, `price > 0`, `stock >= 0` (`422`).
- Verificar unicidade de `sku` (`409` se duplicado).
- Se `stock > 0`, gravar movimentação inicial (`type = 'in'`) em `stock_movements` **dentro da mesma transação**.
- Retornar **`201 Created`** com `{ "message": "...", "data": { ...produto } }`.

#### `PATCH /api/products/{id}/stock`
**Body JSON:**
```json
{
  "type": "in",
  "quantity": 5,
  "reason": "Reposição de fornecedor"
}
```
- Produto deve existir (`404`).
- `type` deve ser `"in"` ou `"out"`, `quantity` inteiro `> 0`, `reason` obrigatório (`422`).
- Em transação com `SELECT ... FOR UPDATE`, impedir que o estoque fique negativo em saídas (`409`).
- Atualizar `products.stock` e registrar em `stock_movements`.
- Retornar **`200 OK`** com `{ "message": "...", "data": { ...produto atualizado } }`.

---

### 2. Cupons (`CouponController`)

#### `GET /api/coupons`
**Resposta `200 OK`:**
```json
{
  "data": [
    {
      "id": 1,
      "code": "BEMVINDO10",
      "type": "percentage",
      "value": 10.0,
      "min_order_value": 100.0,
      "max_uses": null,
      "used_count": 0,
      "expires_at": null,
      "active": true
    }
  ]
}
```

#### `POST /api/coupons/validate`
**Body JSON:**
```json
{
  "code": "BEMVINDO10",
  "subtotal": 350.0
}
```
Regras obrigatórias:
1. Buscar `code` com `trim` e case-insensitive (`404` se não existir).
2. `active = 1` (`422` se inativo).
3. `expires_at IS NULL` ou `expires_at > NOW()` (`422` se expirado).
4. `max_uses IS NULL` ou `used_count < max_uses` (`422` se esgotado).
5. `subtotal >= min_order_value` (`422` se abaixo do mínimo).
6. Calcular desconto (`percentage` ou `fixed`), **nunca excedendo o `subtotal`**.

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

**Resposta `200 OK`:**
```json
{
  "data": [
    {
      "id": 1,
      "customer_name": "Ana Carolina Souza",
      "customer_email": "ana.souza@example.com",
      "coupon_code": "DESC50",
      "subtotal": 579.8,
      "discount": 50.0,
      "total": 529.8,
      "status": "confirmed",
      "created_at": "2026-12-17 10:00:00",
      "cancelled_at": null,
      "items": [
        {
          "product_id": 1,
          "sku": "PER-001",
          "product_name": "Teclado Mecânico RGB Switch Brown",
          "quantity": 1,
          "unit_price": 349.9,
          "line_total": 349.9
        }
      ]
    }
  ],
  "summary": {
    "confirmed_count": 1,
    "cancelled_count": 1,
    "confirmed_revenue": 529.8
  }
}
```

#### `POST /api/orders`
**Body JSON:**
```json
{
  "customer_name": "João Silva",
  "customer_email": "joao@example.com",
  "coupon_code": "BEMVINDO10",
  "items": [
    { "product_id": 1, "quantity": 2 }
  ]
}
```
Regras obrigatórias (tudo em **uma única transação PDO**):
- Validar nome, e-mail válido e lista não vazia de itens com `quantity > 0`.
- Consolidar itens caso o mesmo `product_id` venha repetido no payload.
- **Nunca confiar em preço/desconto/total enviados pelo cliente** — recalcular tudo no servidor.
- Buscar os produtos com **`SELECT ... FOR UPDATE`** ordenados por `id` (evita deadlocks).
- Garantir que cada produto existe, está ativo e possui estoque suficiente (`409` / `422` + `rollBack`).
- Se houver `coupon_code`, revalidar dentro da transação com `FOR UPDATE` e incrementar `used_count`.
- Inserir em `orders`, `order_items`, atualizar `products.stock` e registrar saídas em `stock_movements` (`type = 'out'`).
- Retornar **`201 Created`** com `{ "message": "...", "data": { ...pedido completo } }`.

#### `POST /api/orders/{id}/cancel`
Regras obrigatórias (em **transação PDO**):
- Buscar pedido com `FOR UPDATE` (`404` se não existir).
- Se já estiver `cancelled`, retornar **`409 Conflict`** (não estornar estoque duas vezes!).
- Atualizar `status = 'cancelled'` e `cancelled_at = NOW()`.
- Devolver a quantidade de cada item ao `products.stock` e registrar em `stock_movements` (`type = 'reversal'`).
- *Diferencial:* se o pedido usou cupom, decrementar `coupons.used_count` (sem deixar ficar `< 0`).
- Retornar **`200 OK`** com `{ "message": "...", "data": { ...pedido atualizado } }`.

---

## 🏆 Critérios de Avaliação (Nível Pleno)

- **Arquitetura & Organização:** separação clara em `Controllers`, `Services`, `Repositories` e `Exceptions` usando namespaces PSR-4 (`App\...`).
- **Segurança:** 100% das queries usando Prepared Statements (zero concatenação de input do usuário), validação de payload no servidor e proteção contra manipulação de preço.
- **Integridade & Concorrência:** uso correto de `beginTransaction()`, `commit()`, `rollBack()` e `SELECT ... FOR UPDATE`.
- **Qualidade HTTP:** status codes semânticos (`200`, `201`, `404`, `405`, `409`, `422`, `500`) e mensagens claras em JSON.
- **Clean Code:** tipagem estrita (`declare(strict_types=1)`), métodos pequenos e coesos.

## ✅ Checklist Final

- [ ] `composer db:setup` executa sem erros
- [ ] `GET /api/products` com filtros `search`, `category`, `in_stock` e `include_inactive`
- [ ] `POST /api/products` com SKU único e registro inicial em `stock_movements`
- [ ] `PATCH /api/products/{id}/stock` impedindo estoque negativo
- [ ] `GET /api/coupons` e `POST /api/coupons/validate` cobrindo os 5 cenários do seed
- [ ] `GET /api/orders` com itens e `summary` atualizado
- [ ] `POST /api/orders` transacional com `FOR UPDATE` e recálculo no servidor
- [ ] `POST /api/orders/{id}/cancel` idempotente (bloqueia duplo cancelamento) com estorno de estoque
- [ ] (Bônus) Testes automatizados com PHPUnit cobrindo as regras de negócio

Bom desafio! 🚀
