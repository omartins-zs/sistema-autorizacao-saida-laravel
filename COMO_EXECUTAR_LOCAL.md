# Executando o Projeto Localmente (Sem Docker)

Este guia descreve como configurar e executar o **Sistema de Autorização de Saídas** diretamente na máquina host usando Laragon, XAMPP ou PHP local.

---

## 🛠️ Pré-requisitos
*   **PHP 8.2 ou superior** (com as extensões `pdo_mysql`, `mbstring`, `openssl`, `xml`, etc. habilitadas)
*   **Composer**
*   **MySQL** rodando na porta **3307**

---

## 🚀 Passo a Passo

### 1) Configurar o Banco de Dados
Acesse seu painel do Laragon/MySQL local e crie o banco de dados se ainda não existir:
```sql
CREATE DATABASE IF NOT EXISTS autorizacao_saida_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2) Preparar Ambiente (.env)
1. Copie o arquivo de exemplo:
   ```bash
   cp .env.example .env
   ```
2. Abra o `.env` e confirme as configurações do MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3307
   DB_DATABASE=autorizacao_saida_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

### 3) Instalar Dependências e Chave
Execute na raiz do projeto:
```bash
composer install
php artisan key:generate
```

### 4) Executar as Migrações e Seeds
Crie as tabelas e alimente-as com os registros padrão (incluindo usuários de teste, colaboradores e departamentos):
```bash
php artisan migrate --seed
```

### 5) Iniciar o Servidor de Desenvolvimento
Inicie o servidor local do Laravel:
```bash
php artisan serve --port=8100
```
O sistema estará disponível em:
👉 **[http://localhost:8100](http://localhost:8100)**

---

## 🔑 Credenciais de Testes

| Perfil | Usuário | Senha | RE |
|--------|---------|-------|----|
| **Administrador** | `admin@empresa.com` | `senha123` | `9001` |
| **Portaria** | `portaria@empresa.com` | `senha123` | `9002` |
| **Recursos Humanos** | `rh@empresa.com` | `senha123` | `9003` |
| **Supervisor** | `supervisor@empresa.com` | `senha123` | `9004` |
| **Comum** | `comum@empresa.com` | `senha123` | `9005` |
