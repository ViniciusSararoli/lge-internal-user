# Dashboard - Eficiência de Produção (Planta A)

Aplicação Laravel simples que mostra a eficiência de produção por linha (Janeiro/2026).

## Requisitos
- PHP 8.2+ (compatível com Laravel 7)
- Composer
- MySQL 8

## Instalação
1. Copie `.env.example` para `.env` e ajuste as credenciais do banco MySQL.
2. Instale dependências:

```bash
composer install
```

3. Execute migrações e seeders:

```bash
php artisan migrate --seed
```

4. Rode o servidor local:

```bash
php artisan serve
```

Acesse: http://127.0.0.1:8000/dashboard

## Estrutura da tabela utilizada
Tabela: `productivities`

Colunas principais:

- `id` (bigint)
- `product_line` (string)
- `produced` (integer)
- `defects` (integer)
- `production_date` (date)
- `created_at`, `updated_at` (timestamps)

Exemplo de INSERT para simular dados (Janeiro/2026):

```sql
INSERT INTO productivities (product_line, produced, defects, production_date, created_at, updated_at) VALUES
('Geladeira 400L', 1500, 45, '2026-01-31', NOW(), NOW()),
('Geladeira 440L', 1500, 54, '2026-01-31', NOW(), NOW()),
('Máquina de Lavar', 1200, 30, '2026-01-31', NOW(), NOW()),
('Máquina de Lavar Louça', 1300, 25, '2026-01-31', NOW(), NOW()),
('TV 32', 1800, 60, '2026-01-31', NOW(), NOW()),
('TV 40', 1700, 50, '2026-01-31', NOW(), NOW()),
('Ar-Condicionado', 900, 20, '2026-01-31', NOW(), NOW()),
('Ar-Condicionado Portatil', 950, 10, '2026-02-31', NOW(), NOW()
);
```

## SQL (criar banco e tabela)

Se preferir criar manualmente o banco e a tabela antes de rodar as migrations, use os comandos SQL abaixo.

1) Criar o banco `lgeletronics`:

```sql
CREATE DATABASE IF NOT EXISTS lgeletronics
	CHARACTER SET utf8mb4
	COLLATE utf8mb4_unicode_ci;
```

2) Criar a tabela `productivities` (estrutura equivalente à migration):

```sql
CREATE TABLE IF NOT EXISTS productivities (
	id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	product_line VARCHAR(255) NOT NULL,
	produced INT NOT NULL DEFAULT 0,
	defects INT NOT NULL DEFAULT 0,
	production_date DATE,
	created_at TIMESTAMP NULL DEFAULT NULL,
	updated_at TIMESTAMP NULL DEFAULT NULL
);
```

Após criar o banco, ajuste as credenciais no arquivo `.env` e rode `php artisan migrate --seed` (ou apenas `php artisan db:seed` se preferir não rodar migrações).

## Observações
- A eficiência é calculada como `(produzida - defeitos) / produzida * 100`.
- O filtro permite ver todas as linhas ou apenas uma linha específica.

## Entregáveis
- Código no repositório (já pronto nesta pasta).
- Este `README.md` com instruções e exemplo de dados.
