# Como Executar — Autorização de Saída

Escolha **um** guia conforme seu ambiente:

| Guia | Quando usar | Requisitos no PC |
| --- | --- | --- |
| **[COMO_EXECUTAR_DOCKER.md](COMO_EXECUTAR_DOCKER.md)** | Executar em qualquer máquina com containers | Docker Desktop |
| **[COMO_EXECUTAR_LOCAL.md](COMO_EXECUTAR_LOCAL.md)** | Desenvolver com Laragon, XAMPP ou Artisan | PHP, Composer, Node.js e MySQL |
| **[ACESSOS_TESTES.md](ACESSOS_TESTES.md)** | Logins, URLs e fluxos de teste | Seeder executado |

---

## Início rápido

### Local — Laragon ou XAMPP

Ative o bloco `LOCAL` no `.env` e execute:

```bash
cp .env.example .env
composer install
npm install
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

Caso queira rodar o worker de fila localmente (necessário para processamento de filas):

```bash
php artisan queue:work
```

Aplicação:

http://127.0.0.1:8000

### Docker

Ative o bloco `DOCKER` no `.env` e execute:

```bash
cp .env.example .env
docker compose up -d --build
```

Aplicação:

http://localhost:8080

---

## Logins demo

As seguintes credenciais foram criadas pelo `UserSeeder` para testes de perfis de acesso:

| Perfil | E-mail | Senha |
| --- | --- | --- |
| Administrador Geral | admin@empresa.com | senha123 |
| Operador Portaria | portaria@empresa.com | senha123 |
| Analista de RH | rh@empresa.com | senha123 |
| Supervisor de TI | supervisor@empresa.com | senha123 |
| Colaborador Comum | comum@empresa.com | senha123 |

---

## URLs principais

| Área | Local | Docker |
| --- | --- | --- |
| Página inicial (Login) | http://127.0.0.1:8000/login | http://localhost:8080/login |
| Dashboard / Fluxo | http://127.0.0.1:8000/inicial | http://localhost:8080/inicial |
| Relatório de Saídas | http://127.0.0.1:8000/relatorio | http://localhost:8080/relatorio |
| Logs de Auditoria | http://127.0.0.1:8000/audit-logs | http://localhost:8080/audit-logs |
| PHPMyAdmin | — | http://localhost:8085 |

---

## Outros documentos

- [ACESSOS_TESTES.md](ACESSOS_TESTES.md) — Credenciais e fluxos de teste
