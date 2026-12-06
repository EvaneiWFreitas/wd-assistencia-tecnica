/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.19-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: wd_assistencia_tecnica
-- ------------------------------------------------------
-- Server version	10.11.19-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `anexos`
--

DROP TABLE IF EXISTS `anexos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `anexos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `os_id` int(10) unsigned DEFAULT NULL,
  `equipamento_id` int(10) unsigned DEFAULT NULL,
  `nome_arquivo` varchar(200) NOT NULL,
  `caminho` varchar(255) NOT NULL,
  `tipo` varchar(60) DEFAULT NULL,
  `tamanho` int(10) unsigned DEFAULT NULL,
  `usuario_id` int(10) unsigned DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_anexo_os` (`os_id`),
  KEY `fk_anexo_equip` (`equipamento_id`),
  CONSTRAINT `fk_anexo_equip` FOREIGN KEY (`equipamento_id`) REFERENCES `equipamentos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_anexo_os` FOREIGN KEY (`os_id`) REFERENCES `ordens_servico` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anexos`
--

LOCK TABLES `anexos` WRITE;
/*!40000 ALTER TABLE `anexos` DISABLE KEYS */;
/*!40000 ALTER TABLE `anexos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `backups`
--

DROP TABLE IF EXISTS `backups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `backups` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nome_arquivo` varchar(200) NOT NULL,
  `tamanho` int(10) unsigned DEFAULT NULL,
  `usuario_id` int(10) unsigned DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `backups`
--

LOCK TABLES `backups` WRITE;
/*!40000 ALTER TABLE `backups` DISABLE KEYS */;
/*!40000 ALTER TABLE `backups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `caixa`
--

DROP TABLE IF EXISTS `caixa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `caixa` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `usuario_abertura` int(10) unsigned DEFAULT NULL,
  `usuario_fechamento` int(10) unsigned DEFAULT NULL,
  `data_abertura` datetime NOT NULL DEFAULT current_timestamp(),
  `data_fechamento` datetime DEFAULT NULL,
  `valor_abertura` decimal(12,2) NOT NULL DEFAULT 0.00,
  `valor_fechamento` decimal(12,2) DEFAULT NULL,
  `saldo_sistema` decimal(12,2) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'aberto',
  `observacoes` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `caixa`
--

LOCK TABLES `caixa` WRITE;
/*!40000 ALTER TABLE `caixa` DISABLE KEYS */;
/*!40000 ALTER TABLE `caixa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `caixa_movimentacoes`
--

DROP TABLE IF EXISTS `caixa_movimentacoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `caixa_movimentacoes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `caixa_id` int(10) unsigned NOT NULL,
  `tipo` varchar(20) NOT NULL,
  `valor` decimal(12,2) NOT NULL DEFAULT 0.00,
  `descricao` varchar(200) DEFAULT NULL,
  `usuario_id` int(10) unsigned DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_mov_caixa` (`caixa_id`),
  CONSTRAINT `fk_mov_caixa` FOREIGN KEY (`caixa_id`) REFERENCES `caixa` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `caixa_movimentacoes`
--

LOCK TABLES `caixa_movimentacoes` WRITE;
/*!40000 ALTER TABLE `caixa_movimentacoes` DISABLE KEYS */;
/*!40000 ALTER TABLE `caixa_movimentacoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categorias_defeitos`
--

DROP TABLE IF EXISTS `categorias_defeitos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorias_defeitos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(120) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias_defeitos`
--

LOCK TABLES `categorias_defeitos` WRITE;
/*!40000 ALTER TABLE `categorias_defeitos` DISABLE KEYS */;
INSERT INTO `categorias_defeitos` VALUES
(1,'Alimentação / Fonte'),
(2,'Imagem / Painel'),
(3,'Áudio'),
(4,'Backlight / Iluminação'),
(5,'Placa Principal'),
(6,'T-CON'),
(7,'Sistema / Software'),
(8,'Conectividade'),
(9,'Superaquecimento'),
(10,'Físico / Estrutural');
/*!40000 ALTER TABLE `categorias_defeitos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categorias_equipamentos`
--

DROP TABLE IF EXISTS `categorias_equipamentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorias_equipamentos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias_equipamentos`
--

LOCK TABLES `categorias_equipamentos` WRITE;
/*!40000 ALTER TABLE `categorias_equipamentos` DISABLE KEYS */;
INSERT INTO `categorias_equipamentos` VALUES
(1,'TV LED','Televisores com retroiluminação LED'),
(2,'TV LCD','Televisores de cristal líquido'),
(3,'TV OLED','Televisores com painel OLED'),
(4,'TV QLED','Televisores com tecnologia Quantum Dot'),
(5,'Smart TV','Televisores com recursos inteligentes'),
(6,'TV Plasma','Televisores de plasma'),
(7,'Monitor','Monitores de vídeo'),
(8,'Computador','Desktop e similares'),
(9,'Notebook','Computadores portáteis'),
(10,'Aparelho de Som','Receiver, amplificadores e afins'),
(11,'Home Theater','Sistemas de home theater'),
(12,'DVD / Blu-ray','Reprodutores de mídia'),
(13,'Projetor','Projetores de imagem'),
(14,'Fonte Eletrônica','Fontes de alimentação'),
(15,'Placa Eletrônica','Placas avulsas'),
(16,'Outros','Outros equipamentos');
/*!40000 ALTER TABLE `categorias_equipamentos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categorias_pecas`
--

DROP TABLE IF EXISTS `categorias_pecas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorias_pecas` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(120) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias_pecas`
--

LOCK TABLES `categorias_pecas` WRITE;
/*!40000 ALTER TABLE `categorias_pecas` DISABLE KEYS */;
INSERT INTO `categorias_pecas` VALUES
(1,'LEDs de Backlight'),
(2,'Barras de LED'),
(3,'Fontes'),
(4,'Placas Principais'),
(5,'Placas T-CON'),
(6,'Capacitores'),
(7,'Resistores'),
(8,'Diodos'),
(9,'Transistores'),
(10,'Circuitos Integrados'),
(11,'Conectores'),
(12,'Cabos Flat'),
(13,'Fusíveis'),
(14,'Componentes Diversos');
/*!40000 ALTER TABLE `categorias_pecas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clientes`
--

DROP TABLE IF EXISTS `clientes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `clientes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) NOT NULL,
  `nome` varchar(180) NOT NULL,
  `tipo` varchar(2) NOT NULL DEFAULT 'PF',
  `cpf_cnpj` varchar(20) DEFAULT NULL,
  `rg_ie` varchar(30) DEFAULT NULL,
  `data_nascimento` date DEFAULT NULL,
  `telefone` varchar(30) DEFAULT NULL,
  `whatsapp` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `cep` varchar(10) DEFAULT NULL,
  `endereco` varchar(180) DEFAULT NULL,
  `numero` varchar(20) DEFAULT NULL,
  `complemento` varchar(80) DEFAULT NULL,
  `bairro` varchar(100) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `estado` varchar(2) DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`),
  KEY `idx_cliente_nome` (`nome`),
  KEY `idx_cliente_cpf` (`cpf_cnpj`),
  KEY `idx_cliente_tel` (`telefone`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clientes`
--

LOCK TABLES `clientes` WRITE;
/*!40000 ALTER TABLE `clientes` DISABLE KEYS */;
INSERT INTO `clientes` VALUES
(1,'CLI00001','William Nascimento','PF','014.195.027-78','','1968-10-15','(21) 96652-5167','(21) 96652-5167','prwilliannascimento@hotmail.com','25565-020','Rua Dardo','0','LOTE 26 QUADRA 233','Vilar dos Teles','uploads/clientes/20261206140250_790938355b.jpg','São João de Meriti','RJ','Nenhuma',1,'2026-12-06 09:28:46','2026-12-06 14:02:50');
/*!40000 ALTER TABLE `clientes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `compras`
--

DROP TABLE IF EXISTS `compras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `compras` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `fornecedor_id` int(10) unsigned DEFAULT NULL,
  `numero_nf` varchar(60) DEFAULT NULL,
  `data_compra` date DEFAULT NULL,
  `valor_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` varchar(20) NOT NULL DEFAULT 'recebida',
  `observacoes` text DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_compra_fornecedor` (`fornecedor_id`),
  CONSTRAINT `fk_compra_fornecedor` FOREIGN KEY (`fornecedor_id`) REFERENCES `fornecedores` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `compras`
--

LOCK TABLES `compras` WRITE;
/*!40000 ALTER TABLE `compras` DISABLE KEYS */;
/*!40000 ALTER TABLE `compras` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `configuracoes`
--

DROP TABLE IF EXISTS `configuracoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `configuracoes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `chave` varchar(100) NOT NULL,
  `valor` text DEFAULT NULL,
  `grupo` varchar(60) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `chave` (`chave`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `configuracoes`
--

LOCK TABLES `configuracoes` WRITE;
/*!40000 ALTER TABLE `configuracoes` DISABLE KEYS */;
INSERT INTO `configuracoes` VALUES
(1,'empresa_nome','W&D Assistência Técnica','empresa'),
(2,'empresa_razao_social','W&D Assistência Técnica','empresa'),
(3,'empresa_fantasia','W&D Assistência Técnica','empresa'),
(4,'empresa_cnpj','','empresa'),
(5,'empresa_ie','','empresa'),
(6,'empresa_telefone','','empresa'),
(7,'empresa_whatsapp','','empresa'),
(8,'empresa_email','prwilliannascimento@hotmail.com','empresa'),
(9,'empresa_endereco','Rua Dardo ','empresa'),
(10,'empresa_numero','','empresa'),
(11,'empresa_bairro','Vilar dos Teles','empresa'),
(12,'empresa_cidade','São João de Meriti','empresa'),
(13,'empresa_estado','RJ','empresa'),
(14,'empresa_cep','25565-020','empresa'),
(15,'empresa_logo','uploads/logo/20261206091512_cc2eb5cf38.png','empresa'),
(16,'empresa_horario','Seg à Sex: 08h às 18h | Sáb: 08h às 12h','empresa'),
(17,'os_prefixo','OS','numeracao'),
(18,'os_proximo_numero','2','numeracao'),
(19,'moeda','BRL','geral'),
(20,'tema_padrao','light','aparencia'),
(21,'termos_garantia','O serviço possui garantia sobre o defeito reparado, não cobrindo mau uso, quedas, oscilações de energia ou intervenção de terceiros.','termos'),
(22,'termos_recebimento','O cliente declara que o equipamento foi recebido nas condições descritas e autoriza o diagnóstico técnico. Equipamentos não retirados em até 90 dias estarão sujeitos a taxas de armazenagem.','termos'),
(23,'email_smtp_host','prwilliannascimento@hotmail.com','email'),
(24,'email_smtp_port','587','email'),
(25,'email_smtp_user','admin@wd.local','email'),
(26,'email_smtp_pass','@mmde0566ev','email'),
(27,'email_remetente','prwilliannascimento@hotmail.com','email');
/*!40000 ALTER TABLE `configuracoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contas_pagar`
--

DROP TABLE IF EXISTS `contas_pagar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contas_pagar` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `fornecedor_id` int(10) unsigned DEFAULT NULL,
  `descricao` varchar(200) NOT NULL,
  `categoria` varchar(80) DEFAULT NULL,
  `valor` decimal(12,2) NOT NULL DEFAULT 0.00,
  `valor_pago` decimal(12,2) NOT NULL DEFAULT 0.00,
  `data_vencimento` date DEFAULT NULL,
  `data_pagamento` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pendente',
  `observacoes` text DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_cp_fornecedor` (`fornecedor_id`),
  CONSTRAINT `fk_cp_fornecedor` FOREIGN KEY (`fornecedor_id`) REFERENCES `fornecedores` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contas_pagar`
--

LOCK TABLES `contas_pagar` WRITE;
/*!40000 ALTER TABLE `contas_pagar` DISABLE KEYS */;
/*!40000 ALTER TABLE `contas_pagar` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contas_receber`
--

DROP TABLE IF EXISTS `contas_receber`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contas_receber` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `os_id` int(10) unsigned DEFAULT NULL,
  `cliente_id` int(10) unsigned DEFAULT NULL,
  `descricao` varchar(200) NOT NULL,
  `valor` decimal(12,2) NOT NULL DEFAULT 0.00,
  `valor_pago` decimal(12,2) NOT NULL DEFAULT 0.00,
  `data_vencimento` date DEFAULT NULL,
  `data_pagamento` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pendente',
  `forma_pagamento` varchar(40) DEFAULT NULL,
  `parcela` varchar(20) DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_cr_os` (`os_id`),
  KEY `fk_cr_cliente` (`cliente_id`),
  CONSTRAINT `fk_cr_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_cr_os` FOREIGN KEY (`os_id`) REFERENCES `ordens_servico` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contas_receber`
--

LOCK TABLES `contas_receber` WRITE;
/*!40000 ALTER TABLE `contas_receber` DISABLE KEYS */;
INSERT INTO `contas_receber` VALUES
(1,1,1,'OS OS00001',380.00,0.00,'2026-12-06',NULL,'pendente','Dinheiro',NULL,NULL,'2026-12-06 14:20:20');
/*!40000 ALTER TABLE `contas_receber` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `defeitos`
--

DROP TABLE IF EXISTS `defeitos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `defeitos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `categoria_id` int(10) unsigned DEFAULT NULL,
  `descricao` varchar(180) NOT NULL,
  `solucao` text DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_defeito_cat` (`categoria_id`),
  CONSTRAINT `fk_defeito_cat` FOREIGN KEY (`categoria_id`) REFERENCES `categorias_defeitos` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `defeitos`
--

LOCK TABLES `defeitos` WRITE;
/*!40000 ALTER TABLE `defeitos` DISABLE KEYS */;
INSERT INTO `defeitos` VALUES
(1,1,'TV não liga','Verificar fonte, fusível, capacitores e tensões de saída','2026-12-06 08:20:26'),
(2,1,'TV liga e desliga','Verificar proteção da fonte e capacitores estufados','2026-12-06 08:20:26'),
(3,1,'Defeito na fonte','Substituir componentes da fonte de alimentação','2026-12-06 08:20:26'),
(4,1,'Curto-circuito','Localizar componente em curto e substituir','2026-12-06 08:20:26'),
(5,2,'Sem imagem','Verificar T-CON, cabos flat e painel','2026-12-06 08:20:26'),
(6,2,'Imagem escura','Verificar backlight e T-CON','2026-12-06 08:20:26'),
(7,2,'Linhas na tela','Verificar T-CON, cabos flat e painel','2026-12-06 08:20:26'),
(8,2,'Tela branca','Verificar T-CON e conexões do painel','2026-12-06 08:20:26'),
(9,2,'Tela azul','Verificar fonte de sinal e placa principal','2026-12-06 08:20:26'),
(10,3,'Sem áudio','Verificar amplificador de áudio e alto-falantes','2026-12-06 08:20:26'),
(11,4,'Problema na iluminação LED','Substituir barras/tiras de LED','2026-12-06 08:20:26'),
(12,4,'Problemas de backlight','Verificar driver de backlight e tiras de LED','2026-12-06 08:20:26'),
(13,5,'Defeito na placa principal','Substituir ou reparar placa principal','2026-12-06 08:20:26'),
(14,6,'Defeito na T-CON','Verificar/substituir placa T-CON','2026-12-06 08:20:26'),
(15,7,'Defeito no sistema operacional','Restaurar firmware / atualização','2026-12-06 08:20:26'),
(16,8,'Problemas de Wi-Fi','Verificar módulo Wi-Fi e configuração','2026-12-06 08:20:26'),
(17,8,'HDMI sem funcionamento','Verificar portas HDMI e controladora','2026-12-06 08:20:26'),
(18,9,'Superaquecimento','Verificar ventilação e dissipação','2026-12-06 08:20:26'),
(19,10,'Tela trincada/danificada','Avaliar substituição do painel','2026-12-06 08:20:26');
/*!40000 ALTER TABLE `defeitos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `despesas`
--

DROP TABLE IF EXISTS `despesas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `despesas` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `descricao` varchar(200) NOT NULL,
  `categoria` varchar(80) DEFAULT NULL,
  `valor` decimal(12,2) NOT NULL DEFAULT 0.00,
  `data_despesa` date DEFAULT NULL,
  `forma_pagamento` varchar(40) DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `despesas`
--

LOCK TABLES `despesas` WRITE;
/*!40000 ALTER TABLE `despesas` DISABLE KEYS */;
/*!40000 ALTER TABLE `despesas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `equipamento_fotos`
--

DROP TABLE IF EXISTS `equipamento_fotos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `equipamento_fotos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `equipamento_id` int(10) unsigned NOT NULL,
  `caminho` varchar(255) NOT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_foto_equip` (`equipamento_id`),
  CONSTRAINT `fk_foto_equip` FOREIGN KEY (`equipamento_id`) REFERENCES `equipamentos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `equipamento_fotos`
--

LOCK TABLES `equipamento_fotos` WRITE;
/*!40000 ALTER TABLE `equipamento_fotos` DISABLE KEYS */;
INSERT INTO `equipamento_fotos` VALUES
(2,1,'uploads/equipamentos/20261206134852_81b7fb5a2d.jpg','2026-12-06 13:48:52');
/*!40000 ALTER TABLE `equipamento_fotos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `equipamentos`
--

DROP TABLE IF EXISTS `equipamentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `equipamentos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) NOT NULL,
  `cliente_id` int(10) unsigned NOT NULL,
  `categoria_id` int(10) unsigned DEFAULT NULL,
  `marca_id` int(10) unsigned DEFAULT NULL,
  `tipo_equipamento` varchar(120) DEFAULT NULL,
  `fabricante` varchar(120) DEFAULT NULL,
  `modelo` varchar(120) DEFAULT NULL,
  `numero_serie` varchar(120) DEFAULT NULL,
  `polegadas` decimal(5,2) DEFAULT NULL,
  `tensao_alimentacao` varchar(30) DEFAULT NULL,
  `estado_fisico` varchar(150) DEFAULT NULL,
  `acessorios_recebidos` text DEFAULT NULL,
  `controle_remoto` tinyint(1) NOT NULL DEFAULT 0,
  `cabo_alimentacao` tinyint(1) NOT NULL DEFAULT 0,
  `base_suporte` tinyint(1) NOT NULL DEFAULT 0,
  `tela_trincada` tinyint(1) NOT NULL DEFAULT 0,
  `observacoes_tecnicas` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`),
  KEY `fk_equip_cliente` (`cliente_id`),
  KEY `fk_equip_categoria` (`categoria_id`),
  KEY `fk_equip_marca` (`marca_id`),
  KEY `idx_equip_serie` (`numero_serie`),
  CONSTRAINT `fk_equip_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias_equipamentos` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_equip_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_equip_marca` FOREIGN KEY (`marca_id`) REFERENCES `marcas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `equipamentos`
--

LOCK TABLES `equipamentos` WRITE;
/*!40000 ALTER TABLE `equipamentos` DISABLE KEYS */;
INSERT INTO `equipamentos` VALUES
(1,'EQP00001',1,1,1,'Televisor de Led de 40 polegadas','Samsung','','',40.00,'110','Ótimo estado','',1,1,0,0,'',1,'2026-12-06 13:32:02','2026-12-06 13:49:09');
/*!40000 ALTER TABLE `equipamentos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estoque_movimentacoes`
--

DROP TABLE IF EXISTS `estoque_movimentacoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `estoque_movimentacoes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `peca_id` int(10) unsigned NOT NULL,
  `tipo` varchar(20) NOT NULL,
  `quantidade` decimal(12,2) NOT NULL DEFAULT 0.00,
  `valor_unitario` decimal(12,2) NOT NULL DEFAULT 0.00,
  `motivo` varchar(200) DEFAULT NULL,
  `os_id` int(10) unsigned DEFAULT NULL,
  `usuario_id` int(10) unsigned DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_mov_peca` (`peca_id`),
  CONSTRAINT `fk_mov_peca` FOREIGN KEY (`peca_id`) REFERENCES `pecas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estoque_movimentacoes`
--

LOCK TABLES `estoque_movimentacoes` WRITE;
/*!40000 ALTER TABLE `estoque_movimentacoes` DISABLE KEYS */;
/*!40000 ALTER TABLE `estoque_movimentacoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fornecedores`
--

DROP TABLE IF EXISTS `fornecedores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `fornecedores` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(180) NOT NULL,
  `tipo` varchar(2) NOT NULL DEFAULT 'PJ',
  `cpf_cnpj` varchar(20) DEFAULT NULL,
  `telefone` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `cep` varchar(10) DEFAULT NULL,
  `endereco` varchar(180) DEFAULT NULL,
  `numero` varchar(20) DEFAULT NULL,
  `complemento` varchar(80) DEFAULT NULL,
  `bairro` varchar(100) DEFAULT NULL,
  `cidade` varchar(100) DEFAULT NULL,
  `estado` varchar(2) DEFAULT NULL,
  `contato` varchar(120) DEFAULT NULL,
  `produtos_fornecidos` text DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fornecedores`
--

LOCK TABLES `fornecedores` WRITE;
/*!40000 ALTER TABLE `fornecedores` DISABLE KEYS */;
/*!40000 ALTER TABLE `fornecedores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `garantias`
--

DROP TABLE IF EXISTS `garantias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `garantias` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `os_id` int(10) unsigned DEFAULT NULL,
  `cliente_id` int(10) unsigned DEFAULT NULL,
  `equipamento_id` int(10) unsigned DEFAULT NULL,
  `numero_os` varchar(20) DEFAULT NULL,
  `servico_executado` text DEFAULT NULL,
  `data_entrega` date DEFAULT NULL,
  `prazo_dias` int(11) NOT NULL DEFAULT 90,
  `data_vencimento` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'ativa',
  `observacoes` text DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_gar_os` (`os_id`),
  KEY `fk_gar_cliente` (`cliente_id`),
  KEY `fk_gar_equip` (`equipamento_id`),
  CONSTRAINT `fk_gar_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_gar_equip` FOREIGN KEY (`equipamento_id`) REFERENCES `equipamentos` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_gar_os` FOREIGN KEY (`os_id`) REFERENCES `ordens_servico` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `garantias`
--

LOCK TABLES `garantias` WRITE;
/*!40000 ALTER TABLE `garantias` DISABLE KEYS */;
/*!40000 ALTER TABLE `garantias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `historico_os`
--

DROP TABLE IF EXISTS `historico_os`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `historico_os` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `os_id` int(10) unsigned NOT NULL,
  `status_anterior` varchar(30) DEFAULT NULL,
  `status_novo` varchar(30) DEFAULT NULL,
  `usuario_id` int(10) unsigned DEFAULT NULL,
  `observacao` varchar(255) DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_hist_os` (`os_id`),
  CONSTRAINT `fk_hist_os` FOREIGN KEY (`os_id`) REFERENCES `ordens_servico` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `historico_os`
--

LOCK TABLES `historico_os` WRITE;
/*!40000 ALTER TABLE `historico_os` DISABLE KEYS */;
INSERT INTO `historico_os` VALUES
(1,1,NULL,'em_diagnostico',1,'OS aberta','2026-12-06 14:07:17'),
(2,1,'em_diagnostico','aguardando_aprovacao',1,'Orçamento ORC00001 enviado','2026-12-06 14:13:06'),
(3,1,'em_diagnostico','entregue',1,'','2026-12-06 14:20:20'),
(4,1,'entregue','entregue',1,'','2026-12-06 14:20:23'),
(5,1,'entregue','aberta',1,'Status alterado na edição','2026-12-06 14:23:15');
/*!40000 ALTER TABLE `historico_os` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `itens_compras`
--

DROP TABLE IF EXISTS `itens_compras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `itens_compras` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `compra_id` int(10) unsigned NOT NULL,
  `peca_id` int(10) unsigned DEFAULT NULL,
  `descricao` varchar(200) DEFAULT NULL,
  `quantidade` decimal(12,2) NOT NULL DEFAULT 1.00,
  `valor_unitario` decimal(12,2) NOT NULL DEFAULT 0.00,
  `valor_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `fk_item_compra` (`compra_id`),
  CONSTRAINT `fk_item_compra` FOREIGN KEY (`compra_id`) REFERENCES `compras` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `itens_compras`
--

LOCK TABLES `itens_compras` WRITE;
/*!40000 ALTER TABLE `itens_compras` DISABLE KEYS */;
/*!40000 ALTER TABLE `itens_compras` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `itens_orcamentos`
--

DROP TABLE IF EXISTS `itens_orcamentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `itens_orcamentos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `orcamento_id` int(10) unsigned NOT NULL,
  `descricao` varchar(200) NOT NULL,
  `quantidade` decimal(12,2) NOT NULL DEFAULT 1.00,
  `valor_unitario` decimal(12,2) NOT NULL DEFAULT 0.00,
  `valor_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `fk_item_orc` (`orcamento_id`),
  CONSTRAINT `fk_item_orc` FOREIGN KEY (`orcamento_id`) REFERENCES `orcamentos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `itens_orcamentos`
--

LOCK TABLES `itens_orcamentos` WRITE;
/*!40000 ALTER TABLE `itens_orcamentos` DISABLE KEYS */;
/*!40000 ALTER TABLE `itens_orcamentos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `licencas`
--

DROP TABLE IF EXISTS `licencas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `licencas` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `tipo` varchar(30) NOT NULL DEFAULT 'demo',
  `data_inicio` date DEFAULT NULL,
  `data_vencimento` date DEFAULT NULL,
  `chave` varchar(120) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'ativa',
  `bloqueado` tinyint(1) NOT NULL DEFAULT 0,
  `observacoes` text DEFAULT NULL,
  `criado_por` int(10) unsigned DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `licencas`
--

LOCK TABLES `licencas` WRITE;
/*!40000 ALTER TABLE `licencas` DISABLE KEYS */;
INSERT INTO `licencas` VALUES
(1,'demo','2026-12-06','2027-01-05',NULL,'ativa',0,NULL,NULL,'2026-12-06 08:20:26',NULL);
/*!40000 ALTER TABLE `licencas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `login_tentativas`
--

DROP TABLE IF EXISTS `login_tentativas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `login_tentativas` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(150) DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `sucesso` tinyint(1) NOT NULL DEFAULT 0,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_login_tent_email` (`email`),
  KEY `idx_login_tent_ip` (`ip`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `login_tentativas`
--

LOCK TABLES `login_tentativas` WRITE;
/*!40000 ALTER TABLE `login_tentativas` DISABLE KEYS */;
INSERT INTO `login_tentativas` VALUES
(1,'admin@wd.local','::1',1,'2026-12-06 08:48:31'),
(2,'admin@wd.local','::1',1,'2026-12-06 08:50:03'),
(3,'admin@wd.local','::1',1,'2026-12-06 08:57:07'),
(4,'prwilliannascimento@hotmail.com','::1',0,'2026-12-06 09:00:23'),
(5,'prwilliannascimento@hotmail.com','::1',1,'2026-12-06 09:00:38'),
(6,'admin@wd.local','::1',1,'2026-12-06 09:12:57'),
(7,'admin@wd.local','::1',1,'2026-12-06 09:14:46'),
(8,'admin@wd.local','::1',1,'2026-12-06 09:16:19'),
(9,'admin@wd.local','::1',1,'2026-12-06 09:17:32'),
(10,'admin@wd.local','::1',1,'2026-12-06 09:21:40'),
(11,'admin@wd.local','::1',1,'2026-12-06 09:26:27'),
(12,'admin@wd.local','::1',1,'2026-12-06 09:39:21'),
(13,'admin@wd.local','::1',1,'2026-12-06 09:44:34'),
(14,'admin@wd.local','::1',1,'2026-12-06 09:47:20'),
(15,'admin@wd.local','::1',1,'2026-12-06 09:50:31'),
(16,'admin@wd.local','::1',1,'2026-12-06 09:51:50'),
(17,'admin@wd.local','::1',1,'2026-12-06 09:52:05'),
(18,'admin@wd.local','::1',1,'2026-12-06 13:19:46'),
(19,'admin@wd.local','::1',1,'2026-12-06 13:27:11'),
(20,'admin@wd.local','::1',1,'2026-12-06 13:33:17'),
(21,'admin@wd.local','::1',1,'2026-12-06 13:55:47'),
(22,'admin@wd.local','::1',1,'2026-12-06 16:28:40'),
(23,'teste_foto_temp@local.test','::1',1,'2026-12-06 16:47:06'),
(24,'prwilliannascimento@hotmail.com','::1',1,'2026-12-06 16:51:04');
/*!40000 ALTER TABLE `login_tentativas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `logs_auditoria`
--

DROP TABLE IF EXISTS `logs_auditoria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `logs_auditoria` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `usuario_id` int(10) unsigned DEFAULT NULL,
  `acao` varchar(80) NOT NULL,
  `tabela_afetada` varchar(80) DEFAULT NULL,
  `registro_id` int(10) unsigned DEFAULT NULL,
  `detalhes` text DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_log_data` (`criado_em`)
) ENGINE=InnoDB AUTO_INCREMENT=67 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logs_auditoria`
--

LOCK TABLES `logs_auditoria` WRITE;
/*!40000 ALTER TABLE `logs_auditoria` DISABLE KEYS */;
INSERT INTO `logs_auditoria` VALUES
(1,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 08:48:31'),
(2,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 08:50:03'),
(3,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 08:57:07'),
(4,1,'upload_logo','configuracoes',NULL,'Logo atualizada','::1','2026-12-06 08:57:08'),
(5,1,'criar','usuarios',3,'Usuário criado: EVANEI FREITAS','::1','2026-12-06 09:00:02'),
(6,1,'logout','usuarios',1,'Logout realizado','::1','2026-12-06 09:00:16'),
(7,3,'login','usuarios',3,'Login realizado','::1','2026-12-06 09:00:38'),
(8,3,'criar','tecnicos',1,'Técnico criado: William Sairú','::1','2026-12-06 09:02:53'),
(9,3,'editar','configuracoes',NULL,'Configurações atualizadas','::1','2026-12-06 09:04:34'),
(10,3,'upload_logo','configuracoes',NULL,'Logo atualizada','::1','2026-12-06 09:04:53'),
(11,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 09:12:57'),
(12,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 09:14:46'),
(13,3,'upload_logo','configuracoes',NULL,'Logo atualizada','::1','2026-12-06 09:15:12'),
(14,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 09:16:19'),
(15,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 09:17:32'),
(16,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 09:21:40'),
(17,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 09:26:27'),
(18,3,'criar','clientes',1,'Cliente criado: William Nascimento','::1','2026-12-06 09:28:46'),
(19,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 09:39:21'),
(20,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 09:44:34'),
(21,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 09:47:20'),
(22,3,'logout','usuarios',3,'Logout realizado','::1','2026-12-06 09:49:40'),
(23,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 09:50:31'),
(24,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 09:51:50'),
(25,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 09:52:05'),
(26,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 13:19:46'),
(27,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 13:27:11'),
(28,1,'criar','equipamentos',1,'Equipamento criado: EQP00001','::1','2026-12-06 13:32:02'),
(29,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 13:33:17'),
(30,1,'editar','equipamentos',1,'Equipamento atualizado','::1','2026-12-06 13:42:59'),
(31,1,'editar','equipamentos',1,'Equipamento atualizado','::1','2026-12-06 13:43:10'),
(32,1,'editar','equipamentos',1,'Equipamento atualizado','::1','2026-12-06 13:48:52'),
(33,1,'equipamento_foto_excluir','equipamentos',1,'Foto removida','::1','2026-12-06 13:49:01'),
(34,1,'editar','equipamentos',1,'Equipamento atualizado','::1','2026-12-06 13:49:09'),
(35,1,'editar','clientes',1,'Cliente atualizado: William Nascimento','::1','2026-12-06 13:54:34'),
(36,1,'editar','clientes',1,'Cliente atualizado: William Nascimento','::1','2026-12-06 13:54:51'),
(37,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 13:55:47'),
(38,1,'editar','clientes',1,'Cliente atualizado: William Nascimento','::1','2026-12-06 13:56:00'),
(39,1,'editar','clientes',1,'Cliente atualizado: William Nascimento','::1','2026-12-06 14:01:03'),
(40,1,'editar','clientes',1,'Cliente atualizado: William Nascimento','::1','2026-12-06 14:01:16'),
(41,1,'editar','clientes',1,'Cliente atualizado: William Nascimento','::1','2026-12-06 14:02:50'),
(42,1,'criar','clientes',2,'Cliente criado: Teste','::1','2026-12-06 14:04:22'),
(43,1,'excluir','clientes',2,'Cliente excluído','::1','2026-12-06 14:04:43'),
(44,1,'criar','ordens_servico',1,'OS criada: OS00001','::1','2026-12-06 14:07:17'),
(45,1,'criar','orcamentos',1,'Orçamento gerado: ORC00001','::1','2026-12-06 14:13:06'),
(46,1,'status_os','ordens_servico',1,'Status de em_diagnostico para entregue','::1','2026-12-06 14:20:20'),
(47,1,'status_os','ordens_servico',1,'Status de entregue para entregue','::1','2026-12-06 14:20:23'),
(48,1,'editar','ordens_servico',1,'OS atualizada','::1','2026-12-06 14:23:15'),
(49,1,'excluir','garantias',1,'Garantia excluída (OS OS00001)','::1','2026-12-06 14:23:22'),
(50,1,'login','usuarios',1,'Login realizado','::1','2026-12-06 16:28:40'),
(51,1,'editar','tecnicos',1,'Técnico atualizado: William Sairú','::1','2026-12-06 16:34:15'),
(52,1,'editar','tecnicos',1,'Técnico atualizado: William Sairú','::1','2026-12-06 16:34:42'),
(53,1,'editar','usuarios',3,'Usuário atualizado: EVANEI FREITAS','::1','2026-12-06 16:43:22'),
(54,4,'login','usuarios',4,'Login realizado','::1','2026-12-06 16:47:06'),
(55,1,'logout','usuarios',1,'Logout realizado','::1','2026-12-06 16:50:54'),
(56,3,'login','usuarios',3,'Login realizado','::1','2026-12-06 16:51:04'),
(57,3,'editar','usuarios',1,'Usuário atualizado: William Administrador','::1','2026-12-06 16:54:57'),
(58,3,'editar','usuarios',1,'Usuário atualizado: William Administrador','::1','2026-12-06 16:55:35'),
(59,3,'editar','usuarios',1,'Usuário atualizado: William Administrador','::1','2026-12-06 16:56:14'),
(60,3,'editar','configuracoes',NULL,'Configurações atualizadas','::1','2026-12-06 16:57:52'),
(61,3,'editar','configuracoes',NULL,'Configurações atualizadas','::1','2026-12-06 17:01:34'),
(62,3,'editar','configuracoes',NULL,'Configurações atualizadas','::1','2026-12-06 17:02:07'),
(63,3,'editar','configuracoes',NULL,'Configurações atualizadas','::1','2026-12-06 17:02:25'),
(64,3,'editar','configuracoes',NULL,'Configurações atualizadas','::1','2026-12-06 17:02:43'),
(65,3,'editar','configuracoes',NULL,'Configurações atualizadas','::1','2026-12-06 17:02:57'),
(66,3,'editar','configuracoes',NULL,'Configurações atualizadas','::1','2026-12-06 17:03:12');
/*!40000 ALTER TABLE `logs_auditoria` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `marcas`
--

DROP TABLE IF EXISTS `marcas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `marcas` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nome` (`nome`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `marcas`
--

LOCK TABLES `marcas` WRITE;
/*!40000 ALTER TABLE `marcas` DISABLE KEYS */;
INSERT INTO `marcas` VALUES
(1,'Samsung');
/*!40000 ALTER TABLE `marcas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `modelos`
--

DROP TABLE IF EXISTS `modelos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `modelos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `marca_id` int(10) unsigned DEFAULT NULL,
  `categoria_id` int(10) unsigned DEFAULT NULL,
  `nome` varchar(120) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_modelo_marca` (`marca_id`),
  KEY `fk_modelo_categoria` (`categoria_id`),
  CONSTRAINT `fk_modelo_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias_equipamentos` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_modelo_marca` FOREIGN KEY (`marca_id`) REFERENCES `marcas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `modelos`
--

LOCK TABLES `modelos` WRITE;
/*!40000 ALTER TABLE `modelos` DISABLE KEYS */;
/*!40000 ALTER TABLE `modelos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orcamentos`
--

DROP TABLE IF EXISTS `orcamentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orcamentos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `numero` varchar(20) NOT NULL,
  `os_id` int(10) unsigned DEFAULT NULL,
  `cliente_id` int(10) unsigned NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pendente',
  `validade` date DEFAULT NULL,
  `valor_mao_obra` decimal(12,2) NOT NULL DEFAULT 0.00,
  `valor_pecas` decimal(12,2) NOT NULL DEFAULT 0.00,
  `desconto` decimal(12,2) NOT NULL DEFAULT 0.00,
  `valor_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `observacoes` text DEFAULT NULL,
  `data_aprovacao` datetime DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `numero` (`numero`),
  KEY `fk_orc_cliente` (`cliente_id`),
  KEY `fk_orc_os` (`os_id`),
  CONSTRAINT `fk_orc_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`),
  CONSTRAINT `fk_orc_os` FOREIGN KEY (`os_id`) REFERENCES `ordens_servico` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orcamentos`
--

LOCK TABLES `orcamentos` WRITE;
/*!40000 ALTER TABLE `orcamentos` DISABLE KEYS */;
INSERT INTO `orcamentos` VALUES
(1,'ORC00001',1,1,'pendente','2026-12-13',380.00,0.00,0.00,380.00,'Em Análise...',NULL,'2026-12-06 14:13:06',NULL);
/*!40000 ALTER TABLE `orcamentos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ordens_servico`
--

DROP TABLE IF EXISTS `ordens_servico`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ordens_servico` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `numero` varchar(20) NOT NULL,
  `cliente_id` int(10) unsigned NOT NULL,
  `equipamento_id` int(10) unsigned DEFAULT NULL,
  `tecnico_id` int(10) unsigned DEFAULT NULL,
  `defeito_informado` text DEFAULT NULL,
  `defeito_constatado` text DEFAULT NULL,
  `diagnostico` text DEFAULT NULL,
  `procedimento_reparo` text DEFAULT NULL,
  `prioridade` varchar(20) NOT NULL DEFAULT 'normal',
  `prazo_estimado` date DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'aberta',
  `valor_mao_obra` decimal(12,2) NOT NULL DEFAULT 0.00,
  `valor_pecas` decimal(12,2) NOT NULL DEFAULT 0.00,
  `desconto` decimal(12,2) NOT NULL DEFAULT 0.00,
  `valor_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `forma_pagamento` varchar(40) DEFAULT NULL,
  `garantia_dias` int(11) NOT NULL DEFAULT 90,
  `acessorios_recebidos` text DEFAULT NULL,
  `condicoes_entrada` text DEFAULT NULL,
  `observacoes` text DEFAULT NULL,
  `assinatura_cliente` varchar(255) DEFAULT NULL,
  `data_abertura` datetime NOT NULL DEFAULT current_timestamp(),
  `data_conclusao` datetime DEFAULT NULL,
  `data_entrega` datetime DEFAULT NULL,
  `criado_por` int(10) unsigned DEFAULT NULL,
  `atualizado_em` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `numero` (`numero`),
  KEY `fk_os_cliente` (`cliente_id`),
  KEY `fk_os_equip` (`equipamento_id`),
  KEY `fk_os_tecnico` (`tecnico_id`),
  KEY `idx_os_status` (`status`),
  KEY `idx_os_abertura` (`data_abertura`),
  CONSTRAINT `fk_os_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`),
  CONSTRAINT `fk_os_equip` FOREIGN KEY (`equipamento_id`) REFERENCES `equipamentos` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_os_tecnico` FOREIGN KEY (`tecnico_id`) REFERENCES `tecnicos` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ordens_servico`
--

LOCK TABLES `ordens_servico` WRITE;
/*!40000 ALTER TABLE `ordens_servico` DISABLE KEYS */;
INSERT INTO `ordens_servico` VALUES
(1,'OS00001',1,1,1,'Esta Inoperante, nada funciona, não acende a tela e nem tem som. Esta, totalmente morta','Esta Inoperante, nada funciona, não acende a tela e nem tem som. Esta, totalmente morta','','','normal','2026-12-12','aberta',380.00,0.00,0.00,380.00,'Dinheiro',90,'','O cliente declara que o equipamento foi recebido nas condições descritas e autoriza o diagnóstico técnico. Equipamentos não retirados em até 90 dias estarão sujeitos a taxas de armazenagem.','',NULL,'2026-12-06 14:07:17','2026-12-06 14:20:20','2026-12-06 14:20:20',1,'2026-12-06 14:23:15');
/*!40000 ALTER TABLE `ordens_servico` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `os_itens`
--

DROP TABLE IF EXISTS `os_itens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `os_itens` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `os_id` int(10) unsigned NOT NULL,
  `tipo` varchar(10) NOT NULL DEFAULT 'peca',
  `peca_id` int(10) unsigned DEFAULT NULL,
  `servico_id` int(10) unsigned DEFAULT NULL,
  `descricao` varchar(200) NOT NULL,
  `quantidade` decimal(12,2) NOT NULL DEFAULT 1.00,
  `valor_unitario` decimal(12,2) NOT NULL DEFAULT 0.00,
  `valor_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_item_os` (`os_id`),
  CONSTRAINT `fk_item_os` FOREIGN KEY (`os_id`) REFERENCES `ordens_servico` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `os_itens`
--

LOCK TABLES `os_itens` WRITE;
/*!40000 ALTER TABLE `os_itens` DISABLE KEYS */;
/*!40000 ALTER TABLE `os_itens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pagamentos`
--

DROP TABLE IF EXISTS `pagamentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pagamentos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `os_id` int(10) unsigned DEFAULT NULL,
  `conta_receber_id` int(10) unsigned DEFAULT NULL,
  `conta_pagar_id` int(10) unsigned DEFAULT NULL,
  `valor` decimal(12,2) NOT NULL DEFAULT 0.00,
  `forma_pagamento` varchar(40) DEFAULT NULL,
  `data_pagamento` date DEFAULT NULL,
  `observacoes` varchar(255) DEFAULT NULL,
  `usuario_id` int(10) unsigned DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pagamentos`
--

LOCK TABLES `pagamentos` WRITE;
/*!40000 ALTER TABLE `pagamentos` DISABLE KEYS */;
/*!40000 ALTER TABLE `pagamentos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pecas`
--

DROP TABLE IF EXISTS `pecas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pecas` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `codigo` varchar(30) NOT NULL,
  `descricao` varchar(200) NOT NULL,
  `marca_id` int(10) unsigned DEFAULT NULL,
  `fornecedor_id` int(10) unsigned DEFAULT NULL,
  `categoria_id` int(10) unsigned DEFAULT NULL,
  `quantidade` decimal(12,2) NOT NULL DEFAULT 0.00,
  `estoque_minimo` decimal(12,2) NOT NULL DEFAULT 0.00,
  `custo_aquisicao` decimal(12,2) NOT NULL DEFAULT 0.00,
  `preco_venda` decimal(12,2) NOT NULL DEFAULT 0.00,
  `localizacao` varchar(80) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`),
  KEY `fk_peca_marca` (`marca_id`),
  KEY `fk_peca_fornecedor` (`fornecedor_id`),
  KEY `fk_peca_categoria` (`categoria_id`),
  CONSTRAINT `fk_peca_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias_pecas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_peca_fornecedor` FOREIGN KEY (`fornecedor_id`) REFERENCES `fornecedores` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_peca_marca` FOREIGN KEY (`marca_id`) REFERENCES `marcas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pecas`
--

LOCK TABLES `pecas` WRITE;
/*!40000 ALTER TABLE `pecas` DISABLE KEYS */;
/*!40000 ALTER TABLE `pecas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `perfil_permissoes`
--

DROP TABLE IF EXISTS `perfil_permissoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `perfil_permissoes` (
  `perfil_id` int(10) unsigned NOT NULL,
  `permissao_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`perfil_id`,`permissao_id`),
  KEY `fk_pp_permissao` (`permissao_id`),
  CONSTRAINT `fk_pp_perfil` FOREIGN KEY (`perfil_id`) REFERENCES `perfis` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pp_permissao` FOREIGN KEY (`permissao_id`) REFERENCES `permissoes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `perfil_permissoes`
--

LOCK TABLES `perfil_permissoes` WRITE;
/*!40000 ALTER TABLE `perfil_permissoes` DISABLE KEYS */;
INSERT INTO `perfil_permissoes` VALUES
(1,1),
(1,2),
(1,3),
(1,4),
(1,5),
(1,6),
(1,7),
(1,8),
(1,9),
(1,10),
(1,11),
(1,12),
(1,13),
(1,14),
(1,15),
(1,16),
(1,17),
(1,18),
(1,19),
(1,20),
(1,21),
(1,22),
(1,23),
(1,24),
(1,25),
(1,26),
(1,27),
(1,28),
(1,29),
(1,30),
(1,31),
(2,1),
(2,2),
(2,3),
(2,4),
(2,5),
(2,6),
(2,7),
(2,8),
(2,9),
(2,10),
(2,11),
(2,12),
(2,13),
(2,14),
(2,15),
(2,16),
(2,17),
(2,18),
(2,19),
(2,20),
(2,21),
(2,22),
(2,23),
(2,24),
(2,25),
(2,26),
(2,27),
(2,28),
(2,29),
(2,30),
(2,31),
(3,1),
(3,2),
(3,3),
(3,4),
(3,5),
(3,6),
(3,7),
(3,8),
(3,9),
(3,10),
(3,11),
(3,12),
(3,13),
(3,14),
(3,15),
(3,16),
(3,17),
(3,18),
(3,19),
(3,22),
(4,1),
(4,2),
(4,3),
(4,4),
(4,5),
(4,6),
(4,8),
(4,9),
(4,10),
(4,18),
(5,1),
(5,2),
(5,4),
(5,6),
(5,7),
(5,8),
(5,9),
(5,12),
(6,1),
(6,2),
(6,8),
(6,10),
(6,18),
(6,20),
(6,21),
(6,22),
(7,1),
(7,12),
(7,13),
(7,14),
(7,15);
/*!40000 ALTER TABLE `perfil_permissoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `perfis`
--

DROP TABLE IF EXISTS `perfis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `perfis` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `perfis`
--

LOCK TABLES `perfis` WRITE;
/*!40000 ALTER TABLE `perfis` DISABLE KEYS */;
INSERT INTO `perfis` VALUES
(1,'Super Administrador','super_admin','Proprietário do software, acesso total'),
(2,'Administrador','admin','Administrador da assistência técnica'),
(3,'Gerente','gerente','Gerente operacional'),
(4,'Recepcionista','recepcionista','Recepção e atendimento'),
(5,'Técnico','tecnico','Técnico de manutenção'),
(6,'Financeiro','financeiro','Responsável financeiro'),
(7,'Estoquista','estoquista','Controle de estoque');
/*!40000 ALTER TABLE `perfis` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissoes`
--

DROP TABLE IF EXISTS `permissoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissoes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `chave` varchar(100) NOT NULL,
  `descricao` varchar(150) DEFAULT NULL,
  `grupo` varchar(60) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `chave` (`chave`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissoes`
--

LOCK TABLES `permissoes` WRITE;
/*!40000 ALTER TABLE `permissoes` DISABLE KEYS */;
INSERT INTO `permissoes` VALUES
(1,'dashboard.acessar','Acessar dashboard','Dashboard'),
(2,'clientes.acessar','Visualizar clientes','Clientes'),
(3,'clientes.gerenciar','Gerenciar clientes','Clientes'),
(4,'equipamentos.acessar','Visualizar equipamentos','Equipamentos'),
(5,'equipamentos.gerenciar','Gerenciar equipamentos','Equipamentos'),
(6,'defeitos.acessar','Visualizar defeitos','Defeitos'),
(7,'defeitos.gerenciar','Gerenciar defeitos','Defeitos'),
(8,'os.acessar','Visualizar ordens de serviço','Ordens de Serviço'),
(9,'os.gerenciar','Gerenciar ordens de serviço','Ordens de Serviço'),
(10,'orcamentos.acessar','Visualizar orçamentos','Orçamentos'),
(11,'orcamentos.gerenciar','Gerenciar orçamentos','Orçamentos'),
(12,'estoque.acessar','Visualizar estoque','Estoque'),
(13,'estoque.gerenciar','Gerenciar estoque','Estoque'),
(14,'fornecedores.acessar','Visualizar fornecedores','Fornecedores'),
(15,'fornecedores.gerenciar','Gerenciar fornecedores','Fornecedores'),
(16,'tecnicos.acessar','Visualizar técnicos','Técnicos'),
(17,'tecnicos.gerenciar','Gerenciar técnicos','Técnicos'),
(18,'garantias.acessar','Visualizar garantias','Garantias'),
(19,'garantias.gerenciar','Gerenciar garantias','Garantias'),
(20,'financeiro.acessar','Visualizar financeiro','Financeiro'),
(21,'financeiro.gerenciar','Gerenciar financeiro','Financeiro'),
(22,'relatorios.acessar','Visualizar relatórios','Relatórios'),
(23,'usuarios.acessar','Visualizar usuários','Usuários'),
(24,'usuarios.gerenciar','Gerenciar usuários','Usuários'),
(25,'configuracoes.acessar','Visualizar configurações','Configurações'),
(26,'configuracoes.gerenciar','Gerenciar configurações','Configurações'),
(27,'licenca.acessar','Visualizar licença','Licença'),
(28,'licenca.gerenciar','Gerenciar licença','Licença'),
(29,'backup.acessar','Visualizar backups','Backup'),
(30,'backup.gerenciar','Gerenciar backups','Backup'),
(31,'auditoria.acessar','Visualizar auditoria','Auditoria');
/*!40000 ALTER TABLE `permissoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `servicos`
--

DROP TABLE IF EXISTS `servicos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `servicos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(150) NOT NULL,
  `descricao` text DEFAULT NULL,
  `categoria` varchar(80) DEFAULT NULL,
  `valor_padrao` decimal(12,2) NOT NULL DEFAULT 0.00,
  `ativo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `servicos`
--

LOCK TABLES `servicos` WRITE;
/*!40000 ALTER TABLE `servicos` DISABLE KEYS */;
INSERT INTO `servicos` VALUES
(1,'Diagnóstico técnico','Avaliação completa do equipamento','Diagnóstico',80.00,1),
(2,'Reparo em fonte de alimentação','Manutenção/reparo da fonte','Reparo',180.00,1),
(3,'Troca de barra de LED','Substituição de tiras de backlight','Reparo',250.00,1),
(4,'Reparo em placa principal','Manutenção da placa principal','Reparo',300.00,1),
(5,'Troca de placa T-CON','Substituição da placa T-CON','Reparo',220.00,1),
(6,'Limpeza interna','Limpeza técnica do equipamento','Manutenção',100.00,1),
(7,'Reinstalação de firmware','Atualização/restauração de software','Software',150.00,1);
/*!40000 ALTER TABLE `servicos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tecnicos`
--

DROP TABLE IF EXISTS `tecnicos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tecnicos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(150) NOT NULL,
  `cpf` varchar(20) DEFAULT NULL,
  `telefone` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `endereco` varchar(200) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `especialidade` varchar(150) DEFAULT NULL,
  `data_contratacao` date DEFAULT NULL,
  `situacao` varchar(20) NOT NULL DEFAULT 'ativo',
  `comissao_percentual` decimal(5,2) NOT NULL DEFAULT 0.00,
  `observacoes` text DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tecnicos`
--

LOCK TABLES `tecnicos` WRITE;
/*!40000 ALTER TABLE `tecnicos` DISABLE KEYS */;
INSERT INTO `tecnicos` VALUES
(1,'William Sairú','','(21) 96652-5167','williamsairu@gmail.com','Rua Dardo','uploads/tecnicos/20261206163442_fe129d4650.jpg','Manutenção de TVs Led, Lcd e Equipamentos Eletrônicos','2000-12-01','ativo',100.00,'Nenhuma...','2026-12-06 09:02:53');
/*!40000 ALTER TABLE `tecnicos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `perfil_id` int(10) unsigned NOT NULL,
  `tecnico_id` int(10) unsigned DEFAULT NULL,
  `telefone` varchar(30) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `ultimo_acesso` datetime DEFAULT NULL,
  `criado_em` datetime NOT NULL DEFAULT current_timestamp(),
  `atualizado_em` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `fk_usuario_perfil` (`perfil_id`),
  CONSTRAINT `fk_usuario_perfil` FOREIGN KEY (`perfil_id`) REFERENCES `perfis` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES
(1,'William Administrador','admin@wd.local','$2y$12$Pser4mUId3qpKJM/r1njneQbW0SE6Uk1Pep80bjHvmuKHW1P17SVm',1,NULL,'(21) 96652-5167','uploads/usuarios/20261206165457_e3ac9f63a7.jpg',1,'2026-12-06 16:28:40','2026-12-06 08:20:26','2026-12-06 16:56:14'),
(3,'EVANEI FREITAS','prwilliannascimento@hotmail.com','$2y$12$xdMnedHCJWWKayLk5tqP1uVhYE.s/Ou3074K6.7w.c4UZaH8mcE72',1,NULL,'(21) 96652-5167','uploads/usuarios/20261206164322_cc14ad7396.jpg',1,'2026-12-06 16:51:04','2026-12-06 09:00:02','2026-12-06 16:43:22');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios_permissoes`
--

DROP TABLE IF EXISTS `usuarios_permissoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios_permissoes` (
  `usuario_id` int(10) unsigned NOT NULL,
  `permissao_id` int(10) unsigned NOT NULL,
  PRIMARY KEY (`usuario_id`,`permissao_id`),
  KEY `fk_up_permissao` (`permissao_id`),
  CONSTRAINT `fk_up_permissao` FOREIGN KEY (`permissao_id`) REFERENCES `permissoes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_up_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios_permissoes`
--

LOCK TABLES `usuarios_permissoes` WRITE;
/*!40000 ALTER TABLE `usuarios_permissoes` DISABLE KEYS */;
INSERT INTO `usuarios_permissoes` VALUES
(1,1),
(1,2),
(1,3),
(1,4),
(1,5),
(1,6),
(1,7),
(1,8),
(1,9),
(1,10),
(1,11),
(1,12),
(1,13),
(1,14),
(1,15),
(1,16),
(1,17),
(1,18),
(1,19),
(1,20),
(1,21),
(1,22),
(1,23),
(1,24),
(1,25),
(1,26),
(1,27),
(1,28),
(1,29),
(1,30),
(1,31),
(3,1),
(3,2),
(3,3),
(3,4),
(3,5),
(3,6),
(3,7),
(3,8),
(3,9),
(3,10),
(3,11),
(3,12),
(3,13),
(3,14),
(3,15),
(3,16),
(3,17),
(3,18),
(3,19),
(3,20),
(3,21),
(3,22),
(3,23),
(3,24),
(3,25),
(3,26),
(3,27),
(3,28),
(3,29),
(3,30),
(3,31);
/*!40000 ALTER TABLE `usuarios_permissoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'wd_assistencia_tecnica'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-06 17:03:59
