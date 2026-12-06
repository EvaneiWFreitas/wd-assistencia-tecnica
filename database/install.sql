-- =====================================================================
-- W&D - ERP Assistência Técnica
-- Estrutura completa do banco de dados (MySQL 8 / MariaDB)
-- =====================================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- Perfis e permissões
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS perfis (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    slug VARCHAR(50) NOT NULL UNIQUE,
    descricao VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS permissoes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    chave VARCHAR(100) NOT NULL UNIQUE,
    descricao VARCHAR(150) DEFAULT NULL,
    grupo VARCHAR(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS perfil_permissoes (
    perfil_id INT UNSIGNED NOT NULL,
    permissao_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (perfil_id, permissao_id),
    CONSTRAINT fk_pp_perfil FOREIGN KEY (perfil_id) REFERENCES perfis(id) ON DELETE CASCADE,
    CONSTRAINT fk_pp_permissao FOREIGN KEY (permissao_id) REFERENCES permissoes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    perfil_id INT UNSIGNED NOT NULL,
    tecnico_id INT UNSIGNED DEFAULT NULL,
    telefone VARCHAR(30) DEFAULT NULL,
    status TINYINT(1) NOT NULL DEFAULT 1,
    ultimo_acesso DATETIME DEFAULT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT NULL,
    CONSTRAINT fk_usuario_perfil FOREIGN KEY (perfil_id) REFERENCES perfis(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS usuarios_permissoes (
    usuario_id INT UNSIGNED NOT NULL,
    permissao_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (usuario_id, permissao_id),
    CONSTRAINT fk_up_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    CONSTRAINT fk_up_permissao FOREIGN KEY (permissao_id) REFERENCES permissoes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS login_tentativas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) DEFAULT NULL,
    ip VARCHAR(45) DEFAULT NULL,
    sucesso TINYINT(1) NOT NULL DEFAULT 0,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_login_tent_email (email),
    INDEX idx_login_tent_ip (ip)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Clientes
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS clientes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    nome VARCHAR(180) NOT NULL,
    tipo VARCHAR(2) NOT NULL DEFAULT 'PF',
    cpf_cnpj VARCHAR(20) DEFAULT NULL,
    rg_ie VARCHAR(30) DEFAULT NULL,
    data_nascimento DATE DEFAULT NULL,
    telefone VARCHAR(30) DEFAULT NULL,
    whatsapp VARCHAR(30) DEFAULT NULL,
    email VARCHAR(150) DEFAULT NULL,
    cep VARCHAR(10) DEFAULT NULL,
    endereco VARCHAR(180) DEFAULT NULL,
    numero VARCHAR(20) DEFAULT NULL,
    complemento VARCHAR(80) DEFAULT NULL,
    bairro VARCHAR(100) DEFAULT NULL,
    cidade VARCHAR(100) DEFAULT NULL,
    estado VARCHAR(2) DEFAULT NULL,
    observacoes TEXT DEFAULT NULL,
    status TINYINT(1) NOT NULL DEFAULT 1,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT NULL,
    INDEX idx_cliente_nome (nome),
    INDEX idx_cliente_cpf (cpf_cnpj),
    INDEX idx_cliente_tel (telefone)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Equipamentos
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categorias_equipamentos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS marcas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS modelos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    marca_id INT UNSIGNED DEFAULT NULL,
    categoria_id INT UNSIGNED DEFAULT NULL,
    nome VARCHAR(120) NOT NULL,
    CONSTRAINT fk_modelo_marca FOREIGN KEY (marca_id) REFERENCES marcas(id) ON DELETE SET NULL,
    CONSTRAINT fk_modelo_categoria FOREIGN KEY (categoria_id) REFERENCES categorias_equipamentos(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS equipamentos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    cliente_id INT UNSIGNED NOT NULL,
    categoria_id INT UNSIGNED DEFAULT NULL,
    marca_id INT UNSIGNED DEFAULT NULL,
    tipo_equipamento VARCHAR(120) DEFAULT NULL,
    fabricante VARCHAR(120) DEFAULT NULL,
    modelo VARCHAR(120) DEFAULT NULL,
    numero_serie VARCHAR(120) DEFAULT NULL,
    polegadas DECIMAL(5,2) DEFAULT NULL,
    tensao_alimentacao VARCHAR(30) DEFAULT NULL,
    estado_fisico VARCHAR(150) DEFAULT NULL,
    acessorios_recebidos TEXT DEFAULT NULL,
    controle_remoto TINYINT(1) NOT NULL DEFAULT 0,
    cabo_alimentacao TINYINT(1) NOT NULL DEFAULT 0,
    base_suporte TINYINT(1) NOT NULL DEFAULT 0,
    tela_trincada TINYINT(1) NOT NULL DEFAULT 0,
    observacoes_tecnicas TEXT DEFAULT NULL,
    status TINYINT(1) NOT NULL DEFAULT 1,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT NULL,
    CONSTRAINT fk_equip_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
    CONSTRAINT fk_equip_categoria FOREIGN KEY (categoria_id) REFERENCES categorias_equipamentos(id) ON DELETE SET NULL,
    CONSTRAINT fk_equip_marca FOREIGN KEY (marca_id) REFERENCES marcas(id) ON DELETE SET NULL,
    INDEX idx_equip_serie (numero_serie)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS equipamento_fotos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    equipamento_id INT UNSIGNED NOT NULL,
    caminho VARCHAR(255) NOT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_foto_equip FOREIGN KEY (equipamento_id) REFERENCES equipamentos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Defeitos
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categorias_defeitos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS defeitos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT UNSIGNED DEFAULT NULL,
    descricao VARCHAR(180) NOT NULL,
    solucao TEXT DEFAULT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_defeito_cat FOREIGN KEY (categoria_id) REFERENCES categorias_defeitos(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Técnicos
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS tecnicos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    cpf VARCHAR(20) DEFAULT NULL,
    telefone VARCHAR(30) DEFAULT NULL,
    email VARCHAR(150) DEFAULT NULL,
    endereco VARCHAR(200) DEFAULT NULL,
    especialidade VARCHAR(150) DEFAULT NULL,
    data_contratacao DATE DEFAULT NULL,
    situacao VARCHAR(20) NOT NULL DEFAULT 'ativo',
    comissao_percentual DECIMAL(5,2) NOT NULL DEFAULT 0,
    observacoes TEXT DEFAULT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Ordens de Serviço
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS ordens_servico (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(20) NOT NULL UNIQUE,
    cliente_id INT UNSIGNED NOT NULL,
    equipamento_id INT UNSIGNED DEFAULT NULL,
    tecnico_id INT UNSIGNED DEFAULT NULL,
    defeito_informado TEXT DEFAULT NULL,
    defeito_constatado TEXT DEFAULT NULL,
    diagnostico TEXT DEFAULT NULL,
    procedimento_reparo TEXT DEFAULT NULL,
    prioridade VARCHAR(20) NOT NULL DEFAULT 'normal',
    prazo_estimado DATE DEFAULT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'aberta',
    valor_mao_obra DECIMAL(12,2) NOT NULL DEFAULT 0,
    valor_pecas DECIMAL(12,2) NOT NULL DEFAULT 0,
    desconto DECIMAL(12,2) NOT NULL DEFAULT 0,
    valor_total DECIMAL(12,2) NOT NULL DEFAULT 0,
    forma_pagamento VARCHAR(40) DEFAULT NULL,
    garantia_dias INT NOT NULL DEFAULT 90,
    acessorios_recebidos TEXT DEFAULT NULL,
    condicoes_entrada TEXT DEFAULT NULL,
    observacoes TEXT DEFAULT NULL,
    assinatura_cliente VARCHAR(255) DEFAULT NULL,
    data_abertura DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data_conclusao DATETIME DEFAULT NULL,
    data_entrega DATETIME DEFAULT NULL,
    criado_por INT UNSIGNED DEFAULT NULL,
    atualizado_em DATETIME DEFAULT NULL,
    CONSTRAINT fk_os_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    CONSTRAINT fk_os_equip FOREIGN KEY (equipamento_id) REFERENCES equipamentos(id) ON DELETE SET NULL,
    CONSTRAINT fk_os_tecnico FOREIGN KEY (tecnico_id) REFERENCES tecnicos(id) ON DELETE SET NULL,
    INDEX idx_os_status (status),
    INDEX idx_os_abertura (data_abertura)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS historico_os (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    os_id INT UNSIGNED NOT NULL,
    status_anterior VARCHAR(30) DEFAULT NULL,
    status_novo VARCHAR(30) DEFAULT NULL,
    usuario_id INT UNSIGNED DEFAULT NULL,
    observacao VARCHAR(255) DEFAULT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_hist_os FOREIGN KEY (os_id) REFERENCES ordens_servico(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS servicos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    descricao TEXT DEFAULT NULL,
    categoria VARCHAR(80) DEFAULT NULL,
    valor_padrao DECIMAL(12,2) NOT NULL DEFAULT 0,
    ativo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS os_itens (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    os_id INT UNSIGNED NOT NULL,
    tipo VARCHAR(10) NOT NULL DEFAULT 'peca',
    peca_id INT UNSIGNED DEFAULT NULL,
    servico_id INT UNSIGNED DEFAULT NULL,
    descricao VARCHAR(200) NOT NULL,
    quantidade DECIMAL(12,2) NOT NULL DEFAULT 1,
    valor_unitario DECIMAL(12,2) NOT NULL DEFAULT 0,
    valor_total DECIMAL(12,2) NOT NULL DEFAULT 0,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_item_os FOREIGN KEY (os_id) REFERENCES ordens_servico(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Orçamentos
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS orcamentos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(20) NOT NULL UNIQUE,
    os_id INT UNSIGNED DEFAULT NULL,
    cliente_id INT UNSIGNED NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pendente',
    validade DATE DEFAULT NULL,
    valor_mao_obra DECIMAL(12,2) NOT NULL DEFAULT 0,
    valor_pecas DECIMAL(12,2) NOT NULL DEFAULT 0,
    desconto DECIMAL(12,2) NOT NULL DEFAULT 0,
    valor_total DECIMAL(12,2) NOT NULL DEFAULT 0,
    observacoes TEXT DEFAULT NULL,
    data_aprovacao DATETIME DEFAULT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT NULL,
    CONSTRAINT fk_orc_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    CONSTRAINT fk_orc_os FOREIGN KEY (os_id) REFERENCES ordens_servico(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS itens_orcamentos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    orcamento_id INT UNSIGNED NOT NULL,
    descricao VARCHAR(200) NOT NULL,
    quantidade DECIMAL(12,2) NOT NULL DEFAULT 1,
    valor_unitario DECIMAL(12,2) NOT NULL DEFAULT 0,
    valor_total DECIMAL(12,2) NOT NULL DEFAULT 0,
    CONSTRAINT fk_item_orc FOREIGN KEY (orcamento_id) REFERENCES orcamentos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Peças / Estoque
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categorias_pecas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS fornecedores (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(180) NOT NULL,
    tipo VARCHAR(2) NOT NULL DEFAULT 'PJ',
    cpf_cnpj VARCHAR(20) DEFAULT NULL,
    telefone VARCHAR(30) DEFAULT NULL,
    email VARCHAR(150) DEFAULT NULL,
    cep VARCHAR(10) DEFAULT NULL,
    endereco VARCHAR(180) DEFAULT NULL,
    numero VARCHAR(20) DEFAULT NULL,
    complemento VARCHAR(80) DEFAULT NULL,
    bairro VARCHAR(100) DEFAULT NULL,
    cidade VARCHAR(100) DEFAULT NULL,
    estado VARCHAR(2) DEFAULT NULL,
    contato VARCHAR(120) DEFAULT NULL,
    produtos_fornecidos TEXT DEFAULT NULL,
    observacoes TEXT DEFAULT NULL,
    status TINYINT(1) NOT NULL DEFAULT 1,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pecas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(30) NOT NULL UNIQUE,
    descricao VARCHAR(200) NOT NULL,
    marca_id INT UNSIGNED DEFAULT NULL,
    fornecedor_id INT UNSIGNED DEFAULT NULL,
    categoria_id INT UNSIGNED DEFAULT NULL,
    quantidade DECIMAL(12,2) NOT NULL DEFAULT 0,
    estoque_minimo DECIMAL(12,2) NOT NULL DEFAULT 0,
    custo_aquisicao DECIMAL(12,2) NOT NULL DEFAULT 0,
    preco_venda DECIMAL(12,2) NOT NULL DEFAULT 0,
    localizacao VARCHAR(80) DEFAULT NULL,
    status TINYINT(1) NOT NULL DEFAULT 1,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT NULL,
    CONSTRAINT fk_peca_marca FOREIGN KEY (marca_id) REFERENCES marcas(id) ON DELETE SET NULL,
    CONSTRAINT fk_peca_fornecedor FOREIGN KEY (fornecedor_id) REFERENCES fornecedores(id) ON DELETE SET NULL,
    CONSTRAINT fk_peca_categoria FOREIGN KEY (categoria_id) REFERENCES categorias_pecas(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS estoque_movimentacoes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    peca_id INT UNSIGNED NOT NULL,
    tipo VARCHAR(20) NOT NULL,
    quantidade DECIMAL(12,2) NOT NULL DEFAULT 0,
    valor_unitario DECIMAL(12,2) NOT NULL DEFAULT 0,
    motivo VARCHAR(200) DEFAULT NULL,
    os_id INT UNSIGNED DEFAULT NULL,
    usuario_id INT UNSIGNED DEFAULT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_mov_peca FOREIGN KEY (peca_id) REFERENCES pecas(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS compras (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fornecedor_id INT UNSIGNED DEFAULT NULL,
    numero_nf VARCHAR(60) DEFAULT NULL,
    data_compra DATE DEFAULT NULL,
    valor_total DECIMAL(12,2) NOT NULL DEFAULT 0,
    status VARCHAR(20) NOT NULL DEFAULT 'recebida',
    observacoes TEXT DEFAULT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_compra_fornecedor FOREIGN KEY (fornecedor_id) REFERENCES fornecedores(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS itens_compras (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    compra_id INT UNSIGNED NOT NULL,
    peca_id INT UNSIGNED DEFAULT NULL,
    descricao VARCHAR(200) DEFAULT NULL,
    quantidade DECIMAL(12,2) NOT NULL DEFAULT 1,
    valor_unitario DECIMAL(12,2) NOT NULL DEFAULT 0,
    valor_total DECIMAL(12,2) NOT NULL DEFAULT 0,
    CONSTRAINT fk_item_compra FOREIGN KEY (compra_id) REFERENCES compras(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Financeiro
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS contas_receber (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    os_id INT UNSIGNED DEFAULT NULL,
    cliente_id INT UNSIGNED DEFAULT NULL,
    descricao VARCHAR(200) NOT NULL,
    valor DECIMAL(12,2) NOT NULL DEFAULT 0,
    valor_pago DECIMAL(12,2) NOT NULL DEFAULT 0,
    data_vencimento DATE DEFAULT NULL,
    data_pagamento DATE DEFAULT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pendente',
    forma_pagamento VARCHAR(40) DEFAULT NULL,
    parcela VARCHAR(20) DEFAULT NULL,
    observacoes TEXT DEFAULT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_cr_os FOREIGN KEY (os_id) REFERENCES ordens_servico(id) ON DELETE SET NULL,
    CONSTRAINT fk_cr_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contas_pagar (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fornecedor_id INT UNSIGNED DEFAULT NULL,
    descricao VARCHAR(200) NOT NULL,
    categoria VARCHAR(80) DEFAULT NULL,
    valor DECIMAL(12,2) NOT NULL DEFAULT 0,
    valor_pago DECIMAL(12,2) NOT NULL DEFAULT 0,
    data_vencimento DATE DEFAULT NULL,
    data_pagamento DATE DEFAULT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pendente',
    observacoes TEXT DEFAULT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_cp_fornecedor FOREIGN KEY (fornecedor_id) REFERENCES fornecedores(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pagamentos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    os_id INT UNSIGNED DEFAULT NULL,
    conta_receber_id INT UNSIGNED DEFAULT NULL,
    conta_pagar_id INT UNSIGNED DEFAULT NULL,
    valor DECIMAL(12,2) NOT NULL DEFAULT 0,
    forma_pagamento VARCHAR(40) DEFAULT NULL,
    data_pagamento DATE DEFAULT NULL,
    observacoes VARCHAR(255) DEFAULT NULL,
    usuario_id INT UNSIGNED DEFAULT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS despesas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(200) NOT NULL,
    categoria VARCHAR(80) DEFAULT NULL,
    valor DECIMAL(12,2) NOT NULL DEFAULT 0,
    data_despesa DATE DEFAULT NULL,
    forma_pagamento VARCHAR(40) DEFAULT NULL,
    observacoes TEXT DEFAULT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS caixa (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_abertura INT UNSIGNED DEFAULT NULL,
    usuario_fechamento INT UNSIGNED DEFAULT NULL,
    data_abertura DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data_fechamento DATETIME DEFAULT NULL,
    valor_abertura DECIMAL(12,2) NOT NULL DEFAULT 0,
    valor_fechamento DECIMAL(12,2) DEFAULT NULL,
    saldo_sistema DECIMAL(12,2) DEFAULT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'aberto',
    observacoes VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS caixa_movimentacoes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    caixa_id INT UNSIGNED NOT NULL,
    tipo VARCHAR(20) NOT NULL,
    valor DECIMAL(12,2) NOT NULL DEFAULT 0,
    descricao VARCHAR(200) DEFAULT NULL,
    usuario_id INT UNSIGNED DEFAULT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_mov_caixa FOREIGN KEY (caixa_id) REFERENCES caixa(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Garantias
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS garantias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    os_id INT UNSIGNED DEFAULT NULL,
    cliente_id INT UNSIGNED DEFAULT NULL,
    equipamento_id INT UNSIGNED DEFAULT NULL,
    numero_os VARCHAR(20) DEFAULT NULL,
    servico_executado TEXT DEFAULT NULL,
    data_entrega DATE DEFAULT NULL,
    prazo_dias INT NOT NULL DEFAULT 90,
    data_vencimento DATE DEFAULT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'ativa',
    observacoes TEXT DEFAULT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_gar_os FOREIGN KEY (os_id) REFERENCES ordens_servico(id) ON DELETE SET NULL,
    CONSTRAINT fk_gar_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL,
    CONSTRAINT fk_gar_equip FOREIGN KEY (equipamento_id) REFERENCES equipamentos(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Anexos
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS anexos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    os_id INT UNSIGNED DEFAULT NULL,
    equipamento_id INT UNSIGNED DEFAULT NULL,
    nome_arquivo VARCHAR(200) NOT NULL,
    caminho VARCHAR(255) NOT NULL,
    tipo VARCHAR(60) DEFAULT NULL,
    tamanho INT UNSIGNED DEFAULT NULL,
    usuario_id INT UNSIGNED DEFAULT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_anexo_os FOREIGN KEY (os_id) REFERENCES ordens_servico(id) ON DELETE CASCADE,
    CONSTRAINT fk_anexo_equip FOREIGN KEY (equipamento_id) REFERENCES equipamentos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Configurações, licenças, auditoria, backups
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS configuracoes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    chave VARCHAR(100) NOT NULL UNIQUE,
    valor TEXT DEFAULT NULL,
    grupo VARCHAR(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS licencas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(30) NOT NULL DEFAULT 'demo',
    data_inicio DATE DEFAULT NULL,
    data_vencimento DATE DEFAULT NULL,
    chave VARCHAR(120) DEFAULT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'ativa',
    bloqueado TINYINT(1) NOT NULL DEFAULT 0,
    observacoes TEXT DEFAULT NULL,
    criado_por INT UNSIGNED DEFAULT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS logs_auditoria (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED DEFAULT NULL,
    acao VARCHAR(80) NOT NULL,
    tabela_afetada VARCHAR(80) DEFAULT NULL,
    registro_id INT UNSIGNED DEFAULT NULL,
    detalhes TEXT DEFAULT NULL,
    ip VARCHAR(45) DEFAULT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_log_data (criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS backups (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome_arquivo VARCHAR(200) NOT NULL,
    tamanho INT UNSIGNED DEFAULT NULL,
    usuario_id INT UNSIGNED DEFAULT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- DADOS INICIAIS (referência)
-- =====================================================================

INSERT INTO perfis (nome, slug, descricao) VALUES
('Super Administrador', 'super_admin', 'Proprietário do software, acesso total'),
('Administrador', 'admin', 'Administrador da assistência técnica'),
('Gerente', 'gerente', 'Gerente operacional'),
('Recepcionista', 'recepcionista', 'Recepção e atendimento'),
('Técnico', 'tecnico', 'Técnico de manutenção'),
('Financeiro', 'financeiro', 'Responsável financeiro'),
('Estoquista', 'estoquista', 'Controle de estoque')
ON DUPLICATE KEY UPDATE nome = VALUES(nome);

INSERT INTO permissoes (chave, descricao, grupo) VALUES
('dashboard.acessar','Acessar dashboard','Dashboard'),
('clientes.acessar','Visualizar clientes','Clientes'),
('clientes.gerenciar','Gerenciar clientes','Clientes'),
('equipamentos.acessar','Visualizar equipamentos','Equipamentos'),
('equipamentos.gerenciar','Gerenciar equipamentos','Equipamentos'),
('defeitos.acessar','Visualizar defeitos','Defeitos'),
('defeitos.gerenciar','Gerenciar defeitos','Defeitos'),
('os.acessar','Visualizar ordens de serviço','Ordens de Serviço'),
('os.gerenciar','Gerenciar ordens de serviço','Ordens de Serviço'),
('orcamentos.acessar','Visualizar orçamentos','Orçamentos'),
('orcamentos.gerenciar','Gerenciar orçamentos','Orçamentos'),
('estoque.acessar','Visualizar estoque','Estoque'),
('estoque.gerenciar','Gerenciar estoque','Estoque'),
('fornecedores.acessar','Visualizar fornecedores','Fornecedores'),
('fornecedores.gerenciar','Gerenciar fornecedores','Fornecedores'),
('tecnicos.acessar','Visualizar técnicos','Técnicos'),
('tecnicos.gerenciar','Gerenciar técnicos','Técnicos'),
('garantias.acessar','Visualizar garantias','Garantias'),
('garantias.gerenciar','Gerenciar garantias','Garantias'),
('financeiro.acessar','Visualizar financeiro','Financeiro'),
('financeiro.gerenciar','Gerenciar financeiro','Financeiro'),
('relatorios.acessar','Visualizar relatórios','Relatórios'),
('usuarios.acessar','Visualizar usuários','Usuários'),
('usuarios.gerenciar','Gerenciar usuários','Usuários'),
('configuracoes.acessar','Visualizar configurações','Configurações'),
('configuracoes.gerenciar','Gerenciar configurações','Configurações'),
('licenca.acessar','Visualizar licença','Licença'),
('licenca.gerenciar','Gerenciar licença','Licença'),
('backup.acessar','Visualizar backups','Backup'),
('backup.gerenciar','Gerenciar backups','Backup'),
('auditoria.acessar','Visualizar auditoria','Auditoria')
ON DUPLICATE KEY UPDATE descricao = VALUES(descricao);

INSERT IGNORE INTO perfil_permissoes (perfil_id, permissao_id)
SELECT p.id, pe.id FROM perfis p CROSS JOIN permissoes pe WHERE p.slug IN ('super_admin','admin');

INSERT IGNORE INTO perfil_permissoes (perfil_id, permissao_id)
SELECT p.id, pe.id FROM perfis p JOIN permissoes pe
WHERE p.slug = 'gerente'
AND pe.chave IN ('dashboard.acessar','clientes.acessar','clientes.gerenciar','equipamentos.acessar','equipamentos.gerenciar','defeitos.acessar','defeitos.gerenciar','os.acessar','os.gerenciar','orcamentos.acessar','orcamentos.gerenciar','estoque.acessar','estoque.gerenciar','fornecedores.acessar','fornecedores.gerenciar','tecnicos.acessar','tecnicos.gerenciar','garantias.acessar','garantias.gerenciar','relatorios.acessar');

INSERT IGNORE INTO perfil_permissoes (perfil_id, permissao_id)
SELECT p.id, pe.id FROM perfis p JOIN permissoes pe
WHERE p.slug = 'recepcionista'
AND pe.chave IN ('dashboard.acessar','clientes.acessar','clientes.gerenciar','equipamentos.acessar','equipamentos.gerenciar','defeitos.acessar','os.acessar','os.gerenciar','orcamentos.acessar','garantias.acessar');

INSERT IGNORE INTO perfil_permissoes (perfil_id, permissao_id)
SELECT p.id, pe.id FROM perfis p JOIN permissoes pe
WHERE p.slug = 'tecnico'
AND pe.chave IN ('dashboard.acessar','clientes.acessar','equipamentos.acessar','defeitos.acessar','defeitos.gerenciar','os.acessar','os.gerenciar','estoque.acessar');

INSERT IGNORE INTO perfil_permissoes (perfil_id, permissao_id)
SELECT p.id, pe.id FROM perfis p JOIN permissoes pe
WHERE p.slug = 'financeiro'
AND pe.chave IN ('dashboard.acessar','clientes.acessar','os.acessar','orcamentos.acessar','financeiro.acessar','financeiro.gerenciar','relatorios.acessar','garantias.acessar');

INSERT IGNORE INTO perfil_permissoes (perfil_id, permissao_id)
SELECT p.id, pe.id FROM perfis p JOIN permissoes pe
WHERE p.slug = 'estoquista'
AND pe.chave IN ('dashboard.acessar','estoque.acessar','estoque.gerenciar','fornecedores.acessar','fornecedores.gerenciar');

INSERT INTO categorias_equipamentos (nome, descricao) VALUES
('TV LED','Televisores com retroiluminação LED'),
('TV LCD','Televisores de cristal líquido'),
('TV OLED','Televisores com painel OLED'),
('TV QLED','Televisores com tecnologia Quantum Dot'),
('Smart TV','Televisores com recursos inteligentes'),
('TV Plasma','Televisores de plasma'),
('Monitor','Monitores de vídeo'),
('Computador','Desktop e similares'),
('Notebook','Computadores portáteis'),
('Aparelho de Som','Receiver, amplificadores e afins'),
('Home Theater','Sistemas de home theater'),
('DVD / Blu-ray','Reprodutores de mídia'),
('Projetor','Projetores de imagem'),
('Fonte Eletrônica','Fontes de alimentação'),
('Placa Eletrônica','Placas avulsas'),
('Outros','Outros equipamentos');

INSERT INTO categorias_defeitos (nome) VALUES
('Alimentação / Fonte'),
('Imagem / Painel'),
('Áudio'),
('Backlight / Iluminação'),
('Placa Principal'),
('T-CON'),
('Sistema / Software'),
('Conectividade'),
('Superaquecimento'),
('Físico / Estrutural');

INSERT INTO defeitos (categoria_id, descricao, solucao) VALUES
((SELECT id FROM categorias_defeitos WHERE nome='Alimentação / Fonte' LIMIT 1),'TV não liga','Verificar fonte, fusível, capacitores e tensões de saída'),
((SELECT id FROM categorias_defeitos WHERE nome='Alimentação / Fonte' LIMIT 1),'TV liga e desliga','Verificar proteção da fonte e capacitores estufados'),
((SELECT id FROM categorias_defeitos WHERE nome='Alimentação / Fonte' LIMIT 1),'Defeito na fonte','Substituir componentes da fonte de alimentação'),
((SELECT id FROM categorias_defeitos WHERE nome='Alimentação / Fonte' LIMIT 1),'Curto-circuito','Localizar componente em curto e substituir'),
((SELECT id FROM categorias_defeitos WHERE nome='Imagem / Painel' LIMIT 1),'Sem imagem','Verificar T-CON, cabos flat e painel'),
((SELECT id FROM categorias_defeitos WHERE nome='Imagem / Painel' LIMIT 1),'Imagem escura','Verificar backlight e T-CON'),
((SELECT id FROM categorias_defeitos WHERE nome='Imagem / Painel' LIMIT 1),'Linhas na tela','Verificar T-CON, cabos flat e painel'),
((SELECT id FROM categorias_defeitos WHERE nome='Imagem / Painel' LIMIT 1),'Tela branca','Verificar T-CON e conexões do painel'),
((SELECT id FROM categorias_defeitos WHERE nome='Imagem / Painel' LIMIT 1),'Tela azul','Verificar fonte de sinal e placa principal'),
((SELECT id FROM categorias_defeitos WHERE nome='Áudio' LIMIT 1),'Sem áudio','Verificar amplificador de áudio e alto-falantes'),
((SELECT id FROM categorias_defeitos WHERE nome='Backlight / Iluminação' LIMIT 1),'Problema na iluminação LED','Substituir barras/tiras de LED'),
((SELECT id FROM categorias_defeitos WHERE nome='Backlight / Iluminação' LIMIT 1),'Problemas de backlight','Verificar driver de backlight e tiras de LED'),
((SELECT id FROM categorias_defeitos WHERE nome='Placa Principal' LIMIT 1),'Defeito na placa principal','Substituir ou reparar placa principal'),
((SELECT id FROM categorias_defeitos WHERE nome='T-CON' LIMIT 1),'Defeito na T-CON','Verificar/substituir placa T-CON'),
((SELECT id FROM categorias_defeitos WHERE nome='Sistema / Software' LIMIT 1),'Defeito no sistema operacional','Restaurar firmware / atualização'),
((SELECT id FROM categorias_defeitos WHERE nome='Conectividade' LIMIT 1),'Problemas de Wi-Fi','Verificar módulo Wi-Fi e configuração'),
((SELECT id FROM categorias_defeitos WHERE nome='Conectividade' LIMIT 1),'HDMI sem funcionamento','Verificar portas HDMI e controladora'),
((SELECT id FROM categorias_defeitos WHERE nome='Superaquecimento' LIMIT 1),'Superaquecimento','Verificar ventilação e dissipação'),
((SELECT id FROM categorias_defeitos WHERE nome='Físico / Estrutural' LIMIT 1),'Tela trincada/danificada','Avaliar substituição do painel');

INSERT INTO categorias_pecas (nome) VALUES
('LEDs de Backlight'),('Barras de LED'),('Fontes'),('Placas Principais'),('Placas T-CON'),
('Capacitores'),('Resistores'),('Diodos'),('Transistores'),('Circuitos Integrados'),
('Conectores'),('Cabos Flat'),('Fusíveis'),('Componentes Diversos');

INSERT INTO servicos (nome, descricao, categoria, valor_padrao) VALUES
('Diagnóstico técnico','Avaliação completa do equipamento','Diagnóstico',80.00),
('Reparo em fonte de alimentação','Manutenção/reparo da fonte','Reparo',180.00),
('Troca de barra de LED','Substituição de tiras de backlight','Reparo',250.00),
('Reparo em placa principal','Manutenção da placa principal','Reparo',300.00),
('Troca de placa T-CON','Substituição da placa T-CON','Reparo',220.00),
('Limpeza interna','Limpeza técnica do equipamento','Manutenção',100.00),
('Reinstalação de firmware','Atualização/restauração de software','Software',150.00);

INSERT INTO configuracoes (chave, valor, grupo) VALUES
('empresa_nome','W&D Assistência Técnica','empresa'),
('empresa_razao_social','','empresa'),
('empresa_fantasia','W&D Assistência Técnica','empresa'),
('empresa_cnpj','','empresa'),
('empresa_ie','','empresa'),
('empresa_telefone','','empresa'),
('empresa_whatsapp','','empresa'),
('empresa_email','','empresa'),
('empresa_endereco','','empresa'),
('empresa_numero','','empresa'),
('empresa_bairro','','empresa'),
('empresa_cidade','','empresa'),
('empresa_estado','','empresa'),
('empresa_cep','','empresa'),
('empresa_logo','','empresa'),
('empresa_horario','Seg à Sex: 08h às 18h | Sáb: 08h às 12h','empresa'),
('os_prefixo','OS','numeracao'),
('os_proximo_numero','1','numeracao'),
('moeda','BRL','geral'),
('tema_padrao','light','aparencia'),
('termos_garantia','O serviço possui garantia sobre o defeito reparado, não cobrindo mau uso, quedas, oscilações de energia ou intervenção de terceiros.','termos'),
('termos_recebimento','O cliente declara que o equipamento foi recebido nas condições descritas e autoriza o diagnóstico técnico. Equipamentos não retirados em até 90 dias estarão sujeitos a taxas de armazenagem.','termos'),
('email_smtp_host','','email'),
('email_smtp_port','587','email'),
('email_smtp_user','','email'),
('email_smtp_pass','','email'),
('email_remetente','','email')
ON DUPLICATE KEY UPDATE chave = VALUES(chave);
