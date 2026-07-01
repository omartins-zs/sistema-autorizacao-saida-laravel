# Sistema de Autorização de Saídas — Laravel

Sistema corporativo de controle e auditoria de fluxo de saídas de colaboradores em tempo real, baseado no visual premium Tailwind CSS, com controle de perfis (roles), assinaturas eletrônicas das ações e logs de auditoria detalhados.

---

## 🎯 Funcionalidades Principais
*   **Controle de Fluxo de Saída**: Cadastro, liberação e controle de retorno.
*   **Sistema de Assinaturas**: Log de histórico de quem autorizou, quem liberou fisicamente na portaria e quem confirmou o retorno.
*   **Logs de Auditoria (Audit Logs)**: Monitoramento automático de criação, atualização e remoção de registros em banco (Old vs New payload), além de logins/logouts com IP e User Agent.
*   **Relatórios Completos**: Filtros avançados por data, colaborador e departamento, com visual elegante.
*   **Visual Premium Dark & Light Mode**: Interface moderna e fluida utilizando Tailwind CSS, fonte Outfit e SweetAlert2.
*   **Níveis de Permissão (Roles)**:
    *   `admin`: Acesso completo ao sistema, logs de auditoria e liberação de fluxos.
    *   `rh`: Visualização de todas as saídas, relatórios amplos e visualização exclusiva de Logs de Auditoria.
    *   `portaria`: Responsável direto por registrar liberação de saída física e confirmação de retornos.
    *   `supervisor`: Cadastra saídas e gerencia retornos apenas dos colaboradores do seu próprio departamento.
    *   `comum`: Visualização limitada ao próprio departamento e cadastro básico de saídas.

---

## 📦 Tecnologias Utilizadas
*   **Laravel 13**
*   **Tailwind CSS** (via CDN)
*   **SweetAlert2**
*   **MySQL** (Porta 3307)
*   **Docker & Docker Compose**

---

## 🚀 Como Executar o Projeto

Consulte os guias específicos para o seu ambiente:
*   [Guia de Execução com Docker](COMO_EXECUTAR_DOCKER.md)
*   [Guia de Execução Local](COMO_EXECUTAR_LOCAL.md)

---

## 📁 Estrutura de Diretórios
*   `app/Http/Controllers`: Lógica de rotas, controle de fluxos e JSON endpoints.
*   `app/Models`: Modelos com relacionamentos e a Trait `Auditable`.
*   `app/Traits/Auditable.php`: Trait Eloquent que gera automaticamente registros em `audit_logs` no create, update e delete.
*   `database/migrations`: Definição de tabelas do MySQL (users, colaboradores, departamentos, saídas, assinaturas, logs).
*   `resources/views`: Blade templates modernos com estilo Tailwind.
*   `docker`: Arquivos de configuração de container Apache, PHP e scripts.
