# Dashboard - Eficiência de Produção (Planta A)

Aplicação Laravel simples que mostra a eficiência de produção por linha (Janeiro/2026).

## Requisitos
- PHP 7.2+ (compatível com Laravel 7)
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
('Geladeira', 1500, 45, '2026-01-31', NOW(), NOW()),
('Máquina de Lavar', 1200, 30, '2026-01-31', NOW(), NOW()),
('TV', 1800, 60, '2026-01-31', NOW(), NOW()),
('Ar-Condicionado', 900, 20, '2026-01-31', NOW(), NOW());
```

## Observações
- A eficiência é calculada como `(produzida - defeitos) / produzida * 100`.
- O filtro permite ver todas as linhas ou apenas uma linha específica.

## Entregáveis
- Código no repositório (já pronto nesta pasta).
- Este `README.md` com instruções e exemplo de dados.
