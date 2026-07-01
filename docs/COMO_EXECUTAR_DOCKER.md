# Como Executar com Docker — Autorização de Saída

Guia para executar o sistema utilizando Docker Desktop.

---

## Stack e containers

| Container | Função | Porta |
| --- | --- | --- |
| nginx | Servidor web | 8080 |
| app | Laravel com PHP-FPM | Interna |
| mysql | Banco de dados | 3308 |
| phpmyadmin | Administração do banco | 8085 |
| worker | Worker de filas em background | Interna |

---

## 1) Preparar ambiente

```bash
cp .env.example .env
```

Deixe o bloco `DOCKER` ativo e o bloco `LOCAL` comentado:

```env
# LOCAL
# APP_URL=http://127.0.0.1:8000
#
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3307
# DB_DATABASE=autorizacao_saida_db
# DB_USERNAME=root
# DB_PASSWORD=

# DOCKER
APP_URL=http://localhost:8080

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=autorizacao_saida_db
DB_USERNAME=root
DB_PASSWORD=rootpassword
```

> Dentro do Docker, utilizar `DB_HOST=mysql` e `DB_PORT=3306`. A porta `3308` é somente para acesso pelo computador host.

---

## 2) Subir containers

```bash
docker compose up -d --build
docker compose ps
```

---

## 3) Inicialização e migrations

Os comandos necessários para preparar e semear a aplicação no container:

```bash
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app npm install
docker compose exec app npm run build
```

---

## 4) Desenvolvimento e cache

Para limpar todas as configurações e caches em cache do Laravel no container:

```bash
docker compose exec app php artisan optimize:clear
```

---

## 5) Acessos

| Recurso | URL |
| --- | --- |
| Página de Login | http://localhost:8080/login |
| Dashboard Inicial | http://localhost:8080/inicial |
| Relatório de Saídas | http://localhost:8080/relatorio |
| Logs de Auditoria | http://localhost:8080/audit-logs |
| PHPMyAdmin | http://localhost:8085 |

### Credenciais de teste

```txt
Perfil Administrador Geral
URL de login: http://localhost:8080/login
E-mail: admin@empresa.com
Senha: senha123

Perfil Operador Portaria
URL de login: http://localhost:8080/login
E-mail: portaria@empresa.com
Senha: senha123
```

### PHPMyAdmin

```txt
URL: http://localhost:8085
Servidor: mysql
Usuário: root
Senha: rootpassword
```

---

## 6) Logs e diagnóstico

```bash
docker compose logs -f
docker compose logs -f app
docker compose exec app php artisan about
```

---

## 7) Parar ou reconstruir

Para desligar todos os containers sem apagar dados:

```bash
docker compose down
```

Para forçar a reconstrução completa dos containers:

```bash
docker compose up -d --build
```

Para apagar também os volumes persistentes do banco MySQL:

```bash
docker compose down -v
```

> O comando `docker compose down -v` irá apagar definitivamente os dados do banco de dados MySQL de testes.
