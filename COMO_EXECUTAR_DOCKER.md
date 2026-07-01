# Executando o Projeto com Docker

Este guia descreve como inicializar o **Sistema de Autorização de Saídas** utilizando Docker e Docker Compose.

---

## 🛠️ Requisitos
*   **Docker Desktop** (com suporte a containers Linux)
*   **Docker Compose**

---

## 🚀 Passo a Passo

### 1) Preparar Variáveis de Ambiente
Faça uma cópia do arquivo `.env` para o ambiente Docker:
```bash
cp .env.example .env
```
_Nota: O arquivo `docker-compose.yml` já injeta as variáveis de ambiente necessárias para conexão do banco e porta._

### 2) Construir e Iniciar os Containers
Execute o seguinte comando na raiz do projeto:
```bash
docker compose up -d --build
```
Isso fará o download da imagem do MySQL, construirá a imagem customizada do Laravel (com PHP 8.4 + Apache) e iniciará os serviços em background.

### 3) Instalar Dependências e Gerar Chave (Opcional se já não feito)
Você pode executar comandos do Composer e Artisan de dentro do container:
```bash
docker compose exec laravel composer install
docker compose exec laravel php artisan key:generate
```

### 4) Executar as Migrações e Seeds
Alimente o banco MySQL do container com as tabelas e dados de teste:
```bash
docker compose exec laravel php artisan migrate --seed
```

---

## 🌐 Acesso ao Sistema

Após inicializado:
*   **Web App**: [http://localhost:8100](http://localhost:8100)
*   **MySQL Host**: `127.0.0.1:3307` (Senha do root: `rootpassword`)

---

## 🚪 Parar os Serviços
Para desligar os containers sem perder os dados do banco:
```bash
docker compose down
```
Se desejar limpar os volumes de dados do banco também:
```bash
docker compose down -v
```
