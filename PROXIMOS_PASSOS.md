# Heimdall Backend — Próximos Passos

Estado atual: **projeto criado, DDD completo, 13 endpoints funcionando**.
Falta: configurar banco, rodar migrations, testar end-to-end.

---

## PASSO 1 — Instalar o driver SQL Server para PHP

No **terminal do Laragon** (ou PowerShell como admin):

```powershell
# 1. Baixar SQLSRV driver
#    Acesse: https://learn.microsoft.com/en-us/sql/connect/php/download-drivers-php-sql-server
#    Baixe: php_sqlsrv_83_ts_x64.dll e php_pdo_sqlsrv_83_ts_x64.dll
#    (versão 83 = PHP 8.3, ts = thread-safe, x64)

# 2. Copiar os .dll para a pasta de extensões do PHP
#    C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\ext\

# 3. Editar o php.ini (C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.ini)
#    Adicionar ao final:
extension=php_sqlsrv_83_ts_x64.dll
extension=php_pdo_sqlsrv_83_ts_x64.dll

# 4. Verificar
php -m | grep sqlsrv
```

> **Alternativa para desenvolvimento local:** use SQLite para testar sem SQL Server.
> Basta manter `DB_CONNECTION=sqlite` no `.env` e rodar `php artisan migrate`.

---

## PASSO 2 — Configurar o `.env` com o SQL Server do trabalho

Editar `C:\Projetos\Projetos\heimdall-backend\.env`:

```env
DB_CONNECTION=sqlsrv
DB_HOST=SEU_SERVIDOR_SQL     # ← preencher com IP/hostname real
DB_PORT=1433
DB_DATABASE=SEU_BANCO        # ← preencher com nome do banco
DB_USERNAME=sa               # ← usuário com acesso ao banco
DB_PASSWORD=SUA_SENHA

# Ajustar após confirmar o schema da tabela employees com o DBA:
EMPLOYEE_TABLE=dbo.employees
EMPLOYEE_ID_COLUMN=id
EMPLOYEE_NAME_COLUMN=name
EMPLOYEE_PHOTO_COLUMN=photo_url
```

---

## PASSO 3 — Criar o schema e rodar as migrations

```bash
cd C:\Projetos\Projetos\heimdall-backend

# Criar o schema no SQL Server (executar uma vez no SSMS ou via query):
# CREATE SCHEMA access_control;

# Rodar as migrations
php artisan migrate
```

Isso cria as 5 tabelas:
- `access_control.access_devices`
- `access_control.nonce_log`
- `access_control.access_events`
- `access_control.access_systems`
- `access_control.employee_override`

---

## PASSO 4 — Subir o servidor local

```bash
cd C:\Projetos\Projetos\heimdall-backend
php artisan serve
# Servidor em: http://127.0.0.1:8000
```

---

## PASSO 5 — Registrar o device do Heimdall

```bash
# Descobrir o deviceId do tablet (SHA-256 do ANDROID_ID)
# Aparece nos logs do Heimdall ao tentar validar.

# Registrar via API:
curl -X POST http://127.0.0.1:8000/api/v1/devices \
  -H "Content-Type: application/json" \
  -d '{"device_id": "SEU_DEVICE_ID", "employee_badge": "CORP.0000"}'
```

---

## PASSO 6 — Verificação end-to-end com o Heimdall

```bash
# 1. No app Heimdall (local.properties):
HEIMDALL_BASE_URL=http://IP_DO_PC:8000/

# 2. Testar canal legado (sem NFC):
curl -X POST http://127.0.0.1:8000/api/v1/legacy-validate \
  -H "Content-Type: application/json" \
  -d '{"prefix": "CORP", "code": "1234"}'

# Resposta esperada:
# {"approved": true, "employee": {"id": "CORP.1234", "name": "...", "photo_url": "..."}}
# ou
# {"approved": false, "denial_reason": "EMPLOYEE_NOT_FOUND"}

# 3. Testar canal NFC/QR com token real do Huginn → tela APROVADO verde
```

---

## PASSO 7 — Testes unitários (opcional, mas recomendado)

```bash
cd C:\Projetos\Projetos\heimdall-backend

# Rodar testes existentes do Laravel
php artisan test

# A criar: testes dos domain services
# - TokenValidator: HMAC correto, HMAC incorreto, timing attack
# - BadgeCode: parse CORP.1234, PART.999, badge inválido
# - ValidateExitUseCase: todos os cenários de negação + aprovação
```

Criar em: `tests/Unit/Credential/TokenValidatorTest.php`

---

## PASSO 8 — Antes de produção

- [ ] Substituir `TOKEN_HMAC_KEY` e `QR_HMAC_KEY` por chaves seguras (32+ chars aleatórios)
- [ ] Confirmar schema real da tabela `employees` com o DBA e ajustar `.env`
- [ ] Configurar autenticação nos endpoints de gestão (Bearer token ou API key)
- [ ] Confirmar nomes das colunas da tabela `employees` (EMPLOYEE_ID_COLUMN etc.)
- [ ] Substituir hashes de certificate pinning no Heimdall Android (`network_security_config.xml`)
- [ ] Configurar HTTPS (Laragon gera cert local; em produção usar nginx/Apache com cert real)
- [ ] Adicionar limpeza de nonces expirados: `php artisan schedule:run` + job `purgeExpired()`

---

## Estrutura do projeto (referência rápida)

```
heimdall-backend/
├── src/
│   ├── AccessControl/      ← Domínio central (ValidateExitUseCase)
│   ├── Identity/           ← Anti-corruption layer da tabela employees
│   ├── Credential/         ← HMAC, Device whitelist, Nonce anti-replay
│   └── AuditLog/           ← Sync + listagem de eventos
├── app/Providers/
│   └── DomainServiceProvider.php   ← Bind interfaces → implementações
├── routes/api.php          ← 13 endpoints
├── database/migrations/    ← 5 tabelas novas (schema access_control)
├── config/access.php       ← Chaves HMAC, schema, employee mapping
└── .env                    ← Configurar DB e chaves
```

---

## Endpoints disponíveis

| Método | Rota | Uso |
|--------|------|-----|
| POST | `/api/v1/validate` | Heimdall (NFC/QR) |
| POST | `/api/v1/legacy-validate` | Tablet da segurança (selo físico) |
| POST | `/api/v1/audit-sync` | Sync do Heimdall → backend |
| GET | `/api/v1/audit-log` | Painel de auditoria |
| GET/POST | `/api/v1/devices` | Whitelist de devices Huginn |
| DELETE | `/api/v1/devices/{id}` | Revogar device |
| GET/POST | `/api/v1/systems` | Sistemas cadastrados |
| PUT/DELETE | `/api/v1/systems/{id}` | Editar/remover sistema |
| POST | `/api/v1/employees/{badge}/revoke` | Bloquear funcionário |
| DELETE | `/api/v1/employees/{badge}/revoke` | Desbloquear funcionário |
