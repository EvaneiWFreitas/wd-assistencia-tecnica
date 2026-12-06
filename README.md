# 🛠️ W&D — Sistema ERP de Assistência Técnica

**W&D Assistência Técnica** é um sistema ERP desenvolvido para administrar e controlar todos os processos de uma empresa especializada em manutenção de televisores LED, LCD e equipamentos eletrônicos em geral.

O sistema foi desenvolvido para proporcionar mais organização, produtividade, segurança e eficiência na gestão de assistências técnicas, reunindo em uma única plataforma o gerenciamento de clientes, equipamentos, ordens de serviço, orçamentos, estoque, técnicos e financeiro.

O projeto utiliza tecnologias modernas de desenvolvimento web, com interface responsiva, arquitetura MVC e banco de dados MySQL.

---

## 📌 Índice

- [Sobre o Projeto](#-sobre-o-projeto)
- [Principais Funcionalidades](#-principais-funcionalidades)
- [Tecnologias Utilizadas](#-tecnologias-utilizadas)
- [Módulos do Sistema](#-módulos-do-sistema)
- [Sistema de Licenciamento](#-sistema-de-licenciamento)
- [Segurança](#-segurança)
- [Requisitos do Sistema](#-requisitos-do-sistema)
- [Instalação](#-instalação)
- [Estrutura do Projeto](#-estrutura-do-projeto)
- [Backup e Restauração](#-backup-e-restauração)
- [Consulta de Ordem de Serviço](#-consulta-de-ordem-de-serviço)
- [Desenvolvedor](#-desenvolvedor)

---

## 🎯 Sobre o Projeto

O W&D Assistência Técnica foi idealizado para informatizar e profissionalizar a administração de empresas de assistência técnica.

Seu objetivo é facilitar o acompanhamento de cada equipamento recebido, desde a entrada na empresa até a conclusão do reparo e entrega ao cliente.

Com o sistema, é possível controlar todas as etapas do atendimento, registrar diagnósticos técnicos, elaborar orçamentos, administrar peças utilizadas e acompanhar os resultados financeiros.

## 🚀 Principais Funcionalidades

### 📊 Dashboard Administrativo
- Painel de controle com indicadores.
- Resumo das ordens de serviço.
- Acompanhamento dos serviços em andamento.
- Indicadores financeiros e operacionais.

### 👥 Cadastro de Clientes
- Cadastro completo de pessoas físicas e jurídicas.
- CPF/CNPJ, telefone, endereço e e-mail.
- Histórico de atendimentos.
- Pesquisa rápida de clientes.

### 📺 Cadastro de Equipamentos
- Cadastro de televisores LED e LCD.
- Marca, modelo e número de série.
- Registro de acessórios recebidos.
- Descrição do defeito informado.
- Fotografias dos equipamentos.

### 🔧 Ordens de Serviço (OS)
- Abertura e gerenciamento de ordens de serviço.
- Identificação do cliente e equipamento.
- Registro de defeitos relatados.
- Diagnóstico técnico.
- Serviços executados.
- Peças utilizadas.
- Cálculo automático dos valores.
- Histórico de alterações de status.
- Impressão em formato A4 e térmico.
- Geração de garantia.
- Controle de entrega e recebimento.

### 📝 Orçamentos
- Elaboração de orçamentos.
- Aprovação ou recusa pelo cliente.
- Integração com ordens de serviço.
- Impressão e geração de PDF.

### 📦 Controle de Estoque
- Cadastro de peças e componentes eletrônicos.
- Cadastro de fornecedores.
- Controle de entradas e saídas.
- Ajustes de estoque.
- Alerta de estoque mínimo.
- Baixa automática de peças utilizadas nas OS.

### 👨‍🔧 Gestão de Técnicos
- Cadastro de técnicos.
- Controle de situação.
- Comissão por serviços.
- Indicadores de produtividade.

### 💰 Gestão Financeira
- Contas a pagar.
- Contas a receber.
- Controle de pagamentos parciais e totais.
- Abertura e fechamento de caixa.
- Movimentações financeiras.
- Conferência de caixa.

### 🛡️ Controle de Garantias
- Geração de garantias.
- Controle de vencimentos.
- Acompanhamento de situações.
- Histórico de garantias.

### 📈 Relatórios Gerenciais
- Relatórios de ordens de serviço.
- Relatórios financeiros.
- Relatórios de estoque.
- Relatórios de clientes.
- Relatórios de técnicos.
- Relatórios de garantias.
- Exportação de dados em CSV.

### 🔐 Usuários e Permissões
- Gerenciamento de usuários.
- Sete perfis de acesso pré-configurados.
- Controle de permissões por módulo.
- Permissões individuais adicionais.

### ⚙️ Configurações do Sistema
- Cadastro dos dados da empresa.
- Configuração da numeração das OS.
- Personalização da aparência.
- Configuração de logotipo.
- Configuração de e-mail.
- Termos e condições de atendimento.

### 📋 Auditoria
- Registro de ações importantes.
- Histórico de operações.
- Monitoramento de atividades administrativas.

---

## 🔑 Sistema de Licenciamento

O sistema possui módulo próprio de gerenciamento de licenças, permitindo controlar a utilização do software.

Recursos disponíveis:

- Licença demonstrativa.
- Licenças por período determinado.
- Controle de vencimento.
- Renovação de licenças.
- Bloqueio e desbloqueio.
- Licenças com utilização ilimitada.
- Verificação da licença no backend.

**Importante:** o bloqueio é realizado no servidor, protegendo as rotas e funcionalidades do sistema.

---

## 💻 Tecnologias Utilizadas

| Tecnologia | Finalidade |
|---|---|
| PHP 8.2+ | Desenvolvimento backend |
| MySQL / MariaDB | Banco de dados |
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização |
| Bootstrap 5 | Interface responsiva |
| JavaScript | Interatividade |
| jQuery | Manipulação de elementos |
| DataTables | Tabelas e pesquisas |
| Chart.js | Gráficos e indicadores |
| Font Awesome | Ícones |
| PDO | Comunicação com banco de dados |
| Apache | Servidor web |

### Arquitetura

O projeto utiliza uma arquitetura MVC leve (Model-View-Controller), com separação de responsabilidades entre:

- Models: comunicação e manipulação dos dados.
- Views: apresentação das interfaces.
- Controllers: regras de negócio e processamento das requisições.

---

## 🔒 Segurança

O sistema implementa mecanismos de segurança, incluindo:

- PDO com Prepared Statements.
- Proteção CSRF nos formulários POST.
- Senhas criptografadas com `password_hash()`.
- Proteção contra XSS com escape de saída.
- Controle de sessões.
- Cookies HttpOnly e SameSite.
- Regeneração de sessão após autenticação.
- Bloqueio temporário após tentativas inválidas de login.
- Proteção de diretórios internos através do `.htaccess`.
- Verificação de licenciamento no backend.
- Auditoria de operações sensíveis.

---

## ⚙️ Requisitos do Sistema

Para executar o projeto localmente, é necessário:

- Windows 10 ou Windows 11.
- XAMPP.
- PHP 8.2 ou superior.
- MySQL 8 ou MariaDB 10.x.
- Apache com mod_rewrite habilitado.
- Extensões PHP:
  - pdo_mysql
  - mbstring
  - fileinfo
  - json

Para utilização do módulo de backup, também são necessários os executáveis `mysqldump` e `mysql`.

---

## 📥 Instalação

### 1. Baixar o projeto

Clone o repositório:

```bash
git clone https://github.com/EvaneiWFreitas/wd-assistencia-tecnica.git
```

### 2. Copiar para o XAMPP

Coloque a pasta do projeto dentro de:

```text
C:\xampp\htdocs\wd-assistencia-tecnica
```

### 3. Iniciar o servidor

Abra o painel do XAMPP e inicie:

- Apache
- MySQL

### 4. Acessar o instalador

Abra o navegador e acesse:

```text
http://localhost/wd-assistencia-tecnica/
```

O sistema deverá redirecionar automaticamente para o instalador.

### 5. Configurar o sistema

Durante a instalação, informe:

- Host do banco de dados.
- Nome do banco de dados.
- Usuário do MySQL.
- Senha do MySQL.
- Nome da empresa.
- Dados do Super Administrador.

O instalador realizará automaticamente:

- Criação do banco de dados.
- Importação da estrutura SQL.
- Criação do usuário administrador.
- Geração do arquivo `.env`.
- Criação dos diretórios necessários.
- Registro da instalação.

### 6. Finalizar a instalação

Após concluir o processo:

1. Exclua ou renomeie a pasta `install/`.
2. Acesse a tela de login.
3. Entre utilizando as credenciais cadastradas durante a instalação.

**Atenção:** nunca mantenha o instalador acessível em um ambiente de produção.

---

## 📁 Estrutura do Projeto

```text
wd-assistencia-tecnica/
│
├── app/
│   ├── Core/
│   ├── Controllers/
│   ├── Models/
│   ├── Views/
│   └── Helpers/
│
├── config/
│   └── config.php
│
├── database/
│   └── install.sql
│
├── install/
│   └── index.php
│
├── public/
│   └── assets/
│       ├── css/
│       ├── js/
│       └── images/
│
├── routes/
│   └── web.php
│
├── storage/
│   ├── logs/
│   ├── backups/
│   └── installed.lock
│
├── .env.example
├── .htaccess
├── bootstrap.php
├── composer.json
├── index.php
└── README.md
```

---

## 💾 Backup e Restauração

O sistema possui módulo de backup para auxiliar na proteção dos dados.

Acesse:

**Configurações → Backup**

Os arquivos são armazenados em:

```text
storage/backups/
```

Os caminhos dos executáveis MySQL podem ser configurados no arquivo `.env`:

```env
MYSQLDUMP_PATH=
MYSQL_PATH=
```

Recomenda-se realizar backups periódicos e manter cópias em locais externos ao servidor.

---

## 🌐 Consulta de Ordem de Serviço

O sistema disponibiliza uma área de consulta pública para que os clientes acompanhem suas ordens de serviço sem precisar acessar o painel administrativo.

Endereço local:

```text
http://localhost/wd-assistencia-tecnica/consulta
```

A consulta utiliza o número da OS e, opcionalmente, o CPF/CNPJ do cliente.

---

## 👨‍💻 Desenvolvedor

**William Nascimento — Dev. Evanei Freitas**

Desenvolvedor de Software | Engenharia de Software

Projeto desenvolvido para gestão profissional de assistência técnica especializada em televisores e equipamentos eletrônicos.

**GitHub:**  
https://github.com/EvaneiWFreitas

**Repositório do Projeto:**  
https://github.com/EvaneiWFreitas/wd-assistencia-tecnica

---

## 📌 Considerações Finais

O W&D Assistência Técnica tem como propósito oferecer uma ferramenta completa para modernizar a administração de assistências técnicas, proporcionando controle operacional, organização financeira, segurança das informações e qualidade no atendimento aos clientes.

**W&D Assistência Técnica — Tecnologia, Organização e Qualidade em Serviços Eletrônicos.**

---

© 2026 W&D Assistência Técnica. Todos os direitos reservados.
