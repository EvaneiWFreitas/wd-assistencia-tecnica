# W&D — ERP Assistência Técnica

Sistema de gestão completo para assistências técnicas de TV e eletrônicos (e similares), construído em **PHP 8.2+ / MySQL (MariaDB) / Bootstrap 5**, com arquitetura MVC leve, PDO com *prepared statements*, controle de permissões, licenciamento com bloqueio real no backend, auditoria e backup.

## Recursos

- **Ordens de Serviço (OS)**: abertura, diagnóstico, peças e serviços, cálculo automático de totais, histórico de status, impressão (A4 e térmica), geração de garantia e conta a receber na entrega.
- **Clientes / Equipamentos**: cadastro completo, upload de fotos, busca por documento/telefone.
- **Banco de defeitos**: categorias, descrições e soluções técnicas reutilizáveis.
- **Orçamentos**: gerados a partir de uma OS, com aprovação/recusa que atualiza o status da OS, impressão/PDF.
- **Estoque**: peças, fornecedores, movimentações (entrada/saída/ajuste), alerta de estoque mínimo, baixa automática ao usar peça em OS e devolução ao remover.
- **Técnicos**: cadastro, situação, comissão e indicadores de produtividade.
- **Financeiro**: contas a receber e a pagar, baixas (parciais/totais), caixa (abertura, movimentações, fechamento e conferência).
- **Garantias**: criação automática, vencimento e controle de status.
- **Relatórios**: OS, financeiro, estoque, clientes, técnicos, garantias e orçamentos, com exportação CSV.
- **Usuários e permissões**: 7 perfis pré-configurados, permissões por módulo (`acessar`/`gerenciar`) e permissões adicionais por usuário.
- **Licenciamento**: tipos de licença, renovação, bloqueio/desbloqueio e bloqueio efetivo das rotas no servidor.
- **Configurações** da empresa, numeração de OS, termos, aparência, e-mail e logo.
- **Auditoria** de ações e **backup/restauração** do banco via `mysqldump`/`mysql`.
- **Consulta pública** de OS (acompanhamento pelo cliente) sem login.

## Requisitos

- PHP **8.2+** com extensões `pdo_mysql`, `mbstring`, `fileinfo`, `json`.
- MySQL 8 ou MariaDB 10.x.
- Apache com `mod_rewrite` (XAMPP já atende) ou servidor equivalente.
- Para Backup: `mysqldump` e `mysql` (por padrão `C:/xampp/mysql/bin/...`).

## Instalação (XAMPP)

1. Copie o projeto para `C:\xampp\htdocs\wd-assistencia-tecnica`.
2. Certifique-se de que **Apache** e **MySQL** estão iniciados no painel do XAMPP.
3. Acesse `http://localhost/wd-assistencia-tecnica/`.
4. O sistema redireciona automaticamente para o **instalador** (`/install/`).
5. Informe os dados do banco (por padrão `root` sem senha), o nome da empresa e o usuário **Super Administrador**.
6. Ao concluir, por segurança **exclua ou renomeie a pasta `install/`**.
7. Faça login com o e-mail e senha do administrador criado.

O instalador:
- cria o banco (`CREATE DATABASE IF NOT EXISTS`),
- importa `database/install.sql` (estrutura + dados iniciais),
- cria o usuário administrador (senha com `password_hash`),
- gera o arquivo `.env`,
- cria diretórios de armazenamento e o marcador `storage/installed.lock`.

> Se preferir instalar manualmente: crie o banco, importe `database/install.sql`, copie `.env.example` para `.env` ajustando as credenciais, crie um usuário admin com senha hasheada e crie o arquivo `storage/installed.lock`.

## Estrutura

```
index.php              Front controller
bootstrap.php          Bootstrap (config, autoload, sessão)
config/config.php      Configuração e carregamento do .env
routes/web.php         Tabela de rotas + middlewares
app/
  Core/                Database, Router, Controller, Model, Auth, License, Csrf, Flash, Audit, View, Upload
  Helpers/functions.php Funções globais
  Controllers/         Controladores por módulo
  Views/               Views e layouts (app, auth, print)
database/install.sql   Schema completo + seeds
public/assets/         CSS e JS
storage/               logs, backups, installed.lock
install/index.php      Instalador (wizard)
```

## Segurança

- PDO com *prepared statements* em todas as consultas.
- Tokens CSRF em todos os formulários POST.
- Hash de senha com `password_hash` (bcrypt/argon).
- Escape de saída com `e()` (anti-XSS).
- Sessões com cookies `HttpOnly` e `SameSite=Lax`, regeneração no login e timeout por inatividade.
- Bloqueio temporário após tentativas de login inválidas.
- `.htaccess` bloqueia acesso direto a `app/`, `config/`, `database/`, `routes/`, `storage/` e `vendor/`.
- Licença verificada no backend (não apenas visual).
- Auditoria de ações sensíveis.

## Backup

Acesse **Configurações → Backup**. O caminho dos binários do MySQL pode ser ajustado no `.env` (`MYSQLDUMP_PATH` e `MYSQL_PATH`). Os arquivos são gravados em `storage/backups`.

## Consulta pública

O cliente pode acompanhar a OS em `http://localhost/wd-assistencia-tecnica/consulta` informando o número da OS (e, opcionalmente, o CPF/CNPJ).

## Observações

- Os assets de front-end (Bootstrap, Font Awesome, DataTables, Chart.js, jQuery) são carregados por CDN; é necessário acesso à internet no navegador do usuário.
- O instalador cria uma licença de demonstração de 30 dias. Gerencie-a em **Licença**.
# wd-assistencia-tecnica
