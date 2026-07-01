# 🔐 Acessos e Dados de Teste

Utilize as credenciais abaixo para testar as diferentes visões e permissões do sistema. Todos os usuários e registros foram gerados automaticamente via *Seeders*.

## 1. Acesso ao Sistema (Usuários de Teste)

| Perfil | E-mail / Usuário | Senha | Permissão / Detalhes |
| --- | --- | --- | --- |
| **Administrador** | `admin@empresa.com` | `senha123` | Acesso total e ilimitado a todas as saídas, relatórios, painel de auditoria e controle de fluxo. |
| **Portaria** | `portaria@empresa.com` | `senha123` | Responsável pela liberação física das saídas e confirmação dos retornos na portaria da empresa. |
| **Recursos Humanos (RH)** | `rh@empresa.com` | `senha123` | Acesso à visualização de todas as saídas, relatórios gerais e painel exclusivo de Logs de Auditoria. |
| **Supervisor** | `supervisor@empresa.com` | `senha123` | Cadastra e gerencia as saídas/retornos apenas dos colaboradores sob seu departamento (TI). |
| **Comum** | `comum@empresa.com` | `senha123` | Acesso básico. Visualização limitada apenas às saídas do próprio departamento (RH). |

## 2. URLs Principais

| Ambiente | Aplicação (Home) | Login / Painel |
| --- | --- | --- |
| **Docker** | `http://localhost:8100` | `http://localhost:8100/login` |
| **Local** (`php artisan serve`) | `http://localhost:8100` | `http://localhost:8100/login` |

## 3. Vitrine Pública / Páginas para Clientes

*Nota: Este sistema é um painel corporativo fechado de fluxo de saídas. Todas as rotas principais estão sob o middleware de autenticação (`auth`), não possuindo páginas públicas de visualização externa.*

## 4. Validação do Acesso

Validação da saúde da aplicação no ambiente de desenvolvimento:

| Verificação | Resultado Esperado |
| --- | --- |
| Containers (ex: `autorizacao_mysql`, `autorizacao_web`) | Saudáveis / Rodando |
| Tela de login principal | HTTP `200` |
| Login com usuário de teste gerado pelo seeder | Redirecionamento para a Home do Fluxo de Saídas (`/inicial`) |

## 5. Carregar Dados de Teste

Caso o banco de dados seja apagado ou precise ser resetado, basta rodar os comandos abaixo para recriar todas essas credenciais e os registros iniciais da plataforma.

**Com Docker:**
```bash
docker compose exec laravel php artisan migrate:fresh --seed
```

**Rodando Localmente (Sem Docker):**
```bash
php artisan migrate:fresh --seed
```

---

### 📝 Observações:
- O banco de dados é alimentado com departamentos, colaboradores de exemplo (para testes no campo autocompletar) e registros de saídas retroativos para facilitar a visualização e filtragem no relatório.
- Use estas credenciais **apenas** em ambiente local ou Docker de desenvolvimento.
