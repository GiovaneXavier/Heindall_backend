# Heimdall Backend

Backend Laravel para controle de acesso corporativo, seguindo arquitetura **DDD (Domain-Driven Design)** com 4 bounded contexts.

## Visão Geral

O Heimdall Backend valida saídas de funcionários via NFC/QR (app Huginn) e selo físico (tablet da segurança), registra eventos de auditoria e gerencia whitelist de dispositivos e sistemas de acesso.

## Stack

- **PHP 8.3** + **Laravel 11**
- **SQL Server** (produção) / **SQLite** (desenvolvimento local)
- Arquitetura **DDD com Ports & Adapters** (Hexagonal)

## Estrutura do Projeto

```
heimdall-backend/
├── src/
│   ├── AccessControl/          ← Domínio central (ValidateExitUseCase)
│   │   ├── Application/        ← Use cases e DTOs
│   │   ├── Domain/             ← Entidades, ports, value objects
│   │   └── Infrastructure/     ← Controllers, adapters
│   ├── Identity/               ← Anti-corruption layer da tabela employees
│   │   ├── Domain/             ← BadgeCode, Employee, EmployeeCategory
│   │   └── Infrastructure/     ← SqlServerEmployeeRepository
│   ├── Credential/             ← HMAC, Device whitelist, Nonce anti-replay
│   │   ├── Domain/             ← TokenValidator, DeviceRepository, NonceRepository
│   │   └── Infrastructure/     ← Eloquent repositories
│   └── AuditLog/               ← Sync + listagem de eventos
│       ├── Domain/             ← AccessEvent, AccessEventRepository
│       └── Infrastructure/     ← Controllers, Eloquent repositories
├── app/Providers/
│   └── DomainServiceProvider.php   ← Bind interfaces → implementações
├── routes/api.php              ← 13 endpoints REST
├── database/migrations/        ← 5 tabelas (schema access_control)
├── config/access.php           ← Chaves HMAC, schema, mapeamento de colunas
└── .env                        ← Configurações de ambiente
```

## Endpoints

| Método | Rota | Descrição |
|--------|------|-----------|
| POST | `/api/v1/validate` | Validação Heimdall (NFC/QR via Huginn) |
| POST | `/api/v1/legacy-validate` | Validação legada (tablet da segurança) |
| POST | `/api/v1/audit-sync` | Sync de eventos do Heimdall → backend |
| GET | `/api/v1/audit-log` | Listagem do painel de auditoria |
| GET | `/api/v1/devices` | Listar devices na whitelist |
| POST | `/api/v1/devices` | Registrar device Huginn |
| DELETE | `/api/v1/devices/{id}` | Revogar device |
| GET | `/api/v1/systems` | Listar sistemas de acesso |
| POST | `/api/v1/systems` | Cadastrar sistema |
| PUT | `/api/v1/systems/{id}` | Editar sistema |
| DELETE | `/api/v1/systems/{id}` | Remover sistema |
| POST | `/api/v1/employees/{badge}/revoke` | Bloquear funcionário |
| DELETE | `/api/v1/employees/{badge}/revoke` | Desbloquear funcionário |

## Tabelas Criadas pelas Migrations

- `access_control.access_devices` — whitelist de dispositivos Huginn
- `access_control.nonce_log` — log de nonces para anti-replay
- `access_control.access_events` — log de eventos de acesso
- `access_control.access_systems` — sistemas de acesso cadastrados
- `access_control.employee_override` — bloqueios manuais de funcionários

## Instalação e Configuração

### 1. Dependências

```bash
composer install
```

### 2. Configurar `.env`

```env
# Para desenvolvimento local (SQLite):
DB_CONNECTION=sqlite

# Para produção (SQL Server):
DB_CONNECTION=sqlsrv
DB_HOST=SEU_SERVIDOR_SQL
DB_PORT=1433
DB_DATABASE=SEU_BANCO
DB_USERNAME=sa
DB_PASSWORD=SUA_SENHA

# Mapeamento da tabela de funcionários existente:
EMPLOYEE_TABLE=dbo.employees
EMPLOYEE_ID_COLUMN=id
EMPLOYEE_NAME_COLUMN=name
EMPLOYEE_PHOTO_COLUMN=photo_url

# Chaves HMAC (gerar com: php artisan key:generate --show):
TOKEN_HMAC_KEY=chave-secreta-32-chars
QR_HMAC_KEY=chave-secreta-32-chars
```

### 3. Migrations

```bash
# SQL Server: criar schema antes
# CREATE SCHEMA access_control;  (via SSMS)

php artisan migrate
```

### 4. Servidor local

```bash
php artisan serve
# http://127.0.0.1:8000
```

### 5. Registrar device Huginn

```bash
curl -X POST http://127.0.0.1:8000/api/v1/devices \
  -H "Content-Type: application/json" \
  -d '{"device_id": "SEU_DEVICE_ID", "employee_badge": "CORP.0000"}'
```

## Driver SQL Server para PHP (Windows)

1. Baixar `php_sqlsrv_83_ts_x64.dll` e `php_pdo_sqlsrv_83_ts_x64.dll` em [Microsoft Drivers for PHP](https://learn.microsoft.com/en-us/sql/connect/php/download-drivers-php-sql-server)
2. Copiar para `C:\laragon\bin\php\php-8.3.x\ext\`
3. Adicionar ao `php.ini`:
   ```ini
   extension=php_sqlsrv_83_ts_x64.dll
   extension=php_pdo_sqlsrv_83_ts_x64.dll
   ```

## Checklist de Produção

- [ ] Substituir `TOKEN_HMAC_KEY` e `QR_HMAC_KEY` por chaves seguras (32+ chars)
- [ ] Confirmar schema real da tabela `employees` com o DBA e ajustar `.env`
- [ ] Configurar autenticação nos endpoints de gestão (Bearer token ou API key)
- [ ] Substituir hashes de certificate pinning no Heimdall Android (`network_security_config.xml`)
- [ ] Configurar HTTPS (nginx/Apache com certificado real)
- [ ] Configurar limpeza de nonces expirados via scheduler

## Testes

```bash
php artisan test
```

Testes unitários a criar em `tests/Unit/`:
- `Credential/TokenValidatorTest.php` — HMAC correto/incorreto, timing attack
- `Identity/BadgeCodeTest.php` — parse `CORP.1234`, `PART.999`, badge inválido
- `AccessControl/ValidateExitUseCaseTest.php` — todos os cenários de aprovação/negação

## Repositório GitHub

[github.com/GiovaneXavier/Heindall_backend](https://github.com/GiovaneXavier/Heindall_backend)
