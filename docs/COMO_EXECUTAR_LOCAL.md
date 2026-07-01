# Como Executar Localmente — Autorização de Saída

Guia para rodar **sem Docker**, no **Laragon**, **XAMPP** ou com `php artisan serve`.

> **Não quer instalar PHP, Composer ou Node?** Use [COMO_EXECUTAR_DOCKER.md](COMO_EXECUTAR_DOCKER.md) — basta Docker Desktop, em qualquer Windows, Mac ou Linux.

---

## Requisitos

Para rodar localmente, você **não precisa** de uma versão específica do Laragon nem instalar o Laravel globalmente.

O essencial é **Composer** + **PHP** compatível — o framework entra no projeto com `composer install`.

Laragon, XAMPP ou `php artisan serve` são apenas formas de subir o ambiente.

| Ferramenta | Obrigatório? | Versão mínima |
| --- | --- | --- |
| **Composer** | Sim | 2.x |
| **PHP** | Sim | 8.3+ |
| **Node.js** | Sim (assets) | 18+ |
| **NPM** | Sim (assets) | 9+ |
| **MySQL** | Sim | 8.0+ |

Extensões PHP necessárias: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`.

### Ambiente de referência (máquina de desenvolvimento)

Stack usada na elaboração deste projeto — **não é requisito fixo**, só referência do que já foi testado:

| Ferramenta | Versão |
| --- | --- |
| **Laragon** | **6.0.0** |
| PHP (via Laragon) | 8.4.6 |
| Composer | 2.8.12 |
| Laravel (no projeto) | 13.15.0 |
| **Node.js** | **22.14.0+** |
| **NPM** | **11.4.2+** |

Para conferir no seu computador:

```bash
php -v
php artisan --version
composer --version
node -v
npm -v
```

---

## 1) Preparar ambiente

### 1.1 Clonar ou acessar o projeto

```bash
cd c:/laragon/www/sistema-autorizacao-saida-laravel
```

### 1.2 Copiar variáveis de ambiente

```bash
cp .env.example .env
```

No PowerShell:

```powershell
Copy-Item .env.example .env
```

### 1.3 Ativar o ambiente local

Deixe o bloco `LOCAL` ativo e o bloco `DOCKER` comentado no `.env`.

```env
# LOCAL
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=autorizacao_saida_db
DB_USERNAME=root
DB_PASSWORD=

# DOCKER
# APP_URL=http://localhost:8080
#
# DB_CONNECTION=mysql
# DB_HOST=mysql
# DB_PORT=3306
# DB_DATABASE=autorizacao_saida_db
# DB_USERNAME=root
# DB_PASSWORD=rootpassword
```

### 1.4 Criar o banco de dados

Crie o banco pelo HeidiSQL, PHPMyAdmin ou execute:

```sql
CREATE DATABASE autorizacao_saida_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

> No ambiente local, utilizar MySQL na porta **3307**, usuário `root` e senha vazia.

---

## 2) Instalar dependências

```bash
composer install
npm install
```

---

## 3) Inicialização e migrations

```bash
php artisan key:generate
php artisan migrate --seed
npm run build
```

Para recriar todo o banco:

```bash
php artisan migrate:fresh --seed
```

---

## 4) Rodar aplicação

```bash
php artisan serve
```

Aplicação:

http://127.0.0.1:8000

Para desenvolvimento dos assets (Tailwind / Vite):

```bash
npm run dev
```

---

## 5) Filas e workers

Este projeto utiliza filas via banco de dados (`QUEUE_CONNECTION=database`) para processar jobs assíncronos. Suba o worker local executando:

```bash
php artisan queue:work
```

---

## 6) Acessos

| Recurso | URL |
| --- | --- |
| Página de Login | http://127.0.0.1:8000/login |
| Dashboard Inicial | http://127.0.0.1:8000/inicial |
| Relatório de Saídas | http://127.0.0.1:8000/relatorio |
| Logs de Auditoria | http://127.0.0.1:8000/audit-logs |

### Credenciais de teste

```txt
Perfil Administrador Geral
URL de login: http://127.0.0.1:8000/login
E-mail: admin@empresa.com
Senha: senha123

Perfil Operador Portaria
URL de login: http://127.0.0.1:8000/login
E-mail: portaria@empresa.com
Senha: senha123

Perfil Analista de RH
URL de login: http://127.0.0.1:8000/login
E-mail: rh@empresa.com
Senha: senha123
```

---

## 7) Comandos úteis

```bash
php artisan optimize:clear
php artisan route:list
php artisan migrate:status
php artisan about
php artisan test
```

---

## 8) Problemas comuns

### Banco não conecta

```env
DB_HOST=127.0.0.1
DB_PORT=3307
```

### Alterações do `.env` não foram aplicadas

```bash
php artisan optimize:clear
```

### Chave não configurada

```bash
php artisan key:generate
```

### Assets não encontrados

```bash
npm install
npm run build
```

### Tabelas não encontradas

```bash
php artisan migrate --seed
```

---

## Próximo passo

Para ambiente containerizado, consulte [COMO_EXECUTAR_DOCKER.md](COMO_EXECUTAR_DOCKER.md).
