-- ============================================================
-- SisAluguel - Schema do Banco de Dados
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `sisaluguel`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `sisaluguel`;

-- ============================================================
-- Tabela: usuarios
-- ============================================================
CREATE TABLE IF NOT EXISTS `usuarios` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `nome`          VARCHAR(255)  NOT NULL,
    `email`         VARCHAR(255)  NOT NULL UNIQUE,
    `senha`         VARCHAR(255)  NOT NULL,
    `perfil`        ENUM('admin','owner','tenant') NOT NULL DEFAULT 'tenant',
    `telefone`      VARCHAR(20),
    `cpf`           VARCHAR(14),
    `endereco`      TEXT,
    `cidade`        VARCHAR(100),
    `estado`        VARCHAR(2),
    `status`        ENUM('active','inactive') NOT NULL DEFAULT 'active',
    `avatar`        VARCHAR(255),
    `criado_em`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `atualizado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabela: imoveis
-- ============================================================
CREATE TABLE IF NOT EXISTS `imoveis` (
    `id`              INT AUTO_INCREMENT PRIMARY KEY,
    `proprietario_id` INT NOT NULL,
    `titulo`          VARCHAR(255) NOT NULL,
    `descricao`       TEXT,
    `endereco`        VARCHAR(255) NOT NULL,
    `numero`          VARCHAR(20),
    `complemento`     VARCHAR(100),
    `bairro`          VARCHAR(100),
    `cidade`          VARCHAR(100) NOT NULL,
    `estado`          VARCHAR(2)   NOT NULL,
    `cep`             VARCHAR(9)   NOT NULL,
    `tipo`            ENUM('house','apartment','commercial','land','other') NOT NULL DEFAULT 'apartment',
    `quartos`         INT DEFAULT 0,
    `banheiros`       INT DEFAULT 0,
    `vagas`           INT DEFAULT 0,
    `area`            DECIMAL(10,2),
    `valor_aluguel`   DECIMAL(10,2) NOT NULL,
    `valor_deposito`  DECIMAL(10,2) DEFAULT 0.00,
    `status`          ENUM('available','rented','maintenance','inactive') NOT NULL DEFAULT 'available',
    `foto`            VARCHAR(255),
    `criado_em`       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `atualizado_em`   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`proprietario_id`) REFERENCES `usuarios`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabela: contratos
-- ============================================================
CREATE TABLE IF NOT EXISTS `contratos` (
    `id`                INT AUTO_INCREMENT PRIMARY KEY,
    `imovel_id`         INT NOT NULL,
    `proprietario_id`   INT NOT NULL,
    `inquilino_id`      INT NOT NULL,
    `data_inicio`       DATE NOT NULL,
    `data_fim`          DATE NOT NULL,
    `valor_aluguel`     DECIMAL(10,2) NOT NULL,
    `valor_deposito`    DECIMAL(10,2) DEFAULT 0.00,
    `dia_pagamento`     INT NOT NULL DEFAULT 5,
    `status`            ENUM('active','expired','cancelled','pending') NOT NULL DEFAULT 'pending',
    `observacoes`       TEXT,
    `caminho_documento` VARCHAR(255),
    `criado_em`         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `atualizado_em`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`imovel_id`)       REFERENCES `imoveis`(`id`)   ON DELETE RESTRICT,
    FOREIGN KEY (`proprietario_id`) REFERENCES `usuarios`(`id`)  ON DELETE RESTRICT,
    FOREIGN KEY (`inquilino_id`)    REFERENCES `usuarios`(`id`)  ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabela: boletos
-- ============================================================
CREATE TABLE IF NOT EXISTS `boletos` (
    `id`               INT AUTO_INCREMENT PRIMARY KEY,
    `contrato_id`      INT NOT NULL,
    `mes_referencia`   VARCHAR(7) NOT NULL COMMENT 'YYYY-MM',
    `data_vencimento`  DATE NOT NULL,
    `valor`            DECIMAL(10,2) NOT NULL,
    `valor_multa`      DECIMAL(10,2) DEFAULT 0.00,
    `valor_juros`      DECIMAL(10,2) DEFAULT 0.00,
    `valor_total`      DECIMAL(10,2) NOT NULL,
    `status`           ENUM('pending','paid','overdue','cancelled') NOT NULL DEFAULT 'pending',
    `data_pagamento`   DATE,
    `descricao`        TEXT,
    `codigo_barras`    VARCHAR(255),
    `criado_em`        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `atualizado_em`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`contrato_id`) REFERENCES `contratos`(`id`) ON DELETE RESTRICT,
    UNIQUE KEY `uq_contrato_mes` (`contrato_id`, `mes_referencia`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabela: manutencoes
-- ============================================================
CREATE TABLE IF NOT EXISTS `manutencoes` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `contrato_id`   INT NOT NULL,
    `inquilino_id`  INT NOT NULL,
    `imovel_id`     INT NOT NULL,
    `titulo`        VARCHAR(255) NOT NULL,
    `descricao`     TEXT NOT NULL,
    `categoria`     ENUM('electrical','hydraulic','structural','painting','locksmith','other') DEFAULT 'other',
    `prioridade`    ENUM('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
    `status`        ENUM('open','in_progress','completed','cancelled') NOT NULL DEFAULT 'open',
    `notas_admin`   TEXT,
    `concluido_em`  TIMESTAMP NULL,
    `criado_em`     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `atualizado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`contrato_id`)  REFERENCES `contratos`(`id`) ON DELETE RESTRICT,
    FOREIGN KEY (`inquilino_id`) REFERENCES `usuarios`(`id`)  ON DELETE RESTRICT,
    FOREIGN KEY (`imovel_id`)    REFERENCES `imoveis`(`id`)   ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabela: mensagens
-- ============================================================
CREATE TABLE IF NOT EXISTS `mensagens` (
    `id`               INT AUTO_INCREMENT PRIMARY KEY,
    `remetente_id`     INT NOT NULL,
    `destinatario_id`  INT NOT NULL,
    `assunto`          VARCHAR(255) NOT NULL,
    `corpo`            TEXT NOT NULL,
    `lido_em`          TIMESTAMP NULL,
    `criado_em`        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`remetente_id`)    REFERENCES `usuarios`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`destinatario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabela: avisos
-- ============================================================
CREATE TABLE IF NOT EXISTS `avisos` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `autor_id`   INT NOT NULL,
    `titulo`     VARCHAR(255) NOT NULL,
    `conteudo`   TEXT NOT NULL,
    `publico`    ENUM('all','owners','tenants') NOT NULL DEFAULT 'all',
    `criado_em`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`autor_id`) REFERENCES `usuarios`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabela: notificacoes
-- ============================================================
CREATE TABLE IF NOT EXISTS `notificacoes` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT NOT NULL,
    `titulo`     VARCHAR(255) NOT NULL,
    `mensagem`   TEXT NOT NULL,
    `link`       VARCHAR(255),
    `lido_em`    TIMESTAMP NULL,
    `criado_em`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabela: configuracoes_sistema
-- ============================================================
CREATE TABLE IF NOT EXISTS `configuracoes_sistema` (
    `chave`         VARCHAR(100) PRIMARY KEY,
    `valor`         TEXT,
    `descricao`     VARCHAR(255),
    `atualizado_em` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tabela: logs_acoes
-- ============================================================
CREATE TABLE IF NOT EXISTS `logs_acoes` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `usuario_id` INT,
    `acao`       VARCHAR(100) NOT NULL,
    `descricao`  TEXT,
    `ip`         VARCHAR(45),
    `criado_em`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- Dados iniciais
-- ============================================================

-- Admin padrÃ£o (senha: Admin@2025)
INSERT IGNORE INTO `usuarios` (`id`, `nome`, `email`, `senha`, `perfil`, `telefone`, `status`) VALUES
(1, 'Administrador', 'admin@sisaluguel.com',
 '$2y$12$GzBlTAcP9lWl/EzcY660neYClzjCJ32AvLn6vtgSCR6imwrYz6BV.',
 'admin', '(11) 99999-9999', 'active');

-- ProprietÃ¡rio demo
INSERT IGNORE INTO `usuarios` (`id`, `nome`, `email`, `senha`, `perfil`, `telefone`, `cpf`, `status`) VALUES
(2, 'JoÃ£o ProprietÃ¡rio', 'proprietario@demo.com',
 '$2y$12$GzBlTAcP9lWl/EzcY660neYClzjCJ32AvLn6vtgSCR6imwrYz6BV.',
 'owner', '(11) 98888-7777', '123.456.789-00', 'active');

-- Inquilino demo
INSERT IGNORE INTO `usuarios` (`id`, `nome`, `email`, `senha`, `perfil`, `telefone`, `cpf`, `status`) VALUES
(3, 'Maria Inquilina', 'inquilino@demo.com',
 '$2y$12$GzBlTAcP9lWl/EzcY660neYClzjCJ32AvLn6vtgSCR6imwrYz6BV.',
 'tenant', '(11) 97777-6666', '987.654.321-00', 'active');

-- ConfiguraÃ§Ãµes do sistema
INSERT IGNORE INTO `configuracoes_sistema` (`chave`, `valor`, `descricao`) VALUES
('site_name',            'SisAluguel',              'Nome do sistema'),
('site_email',          'contato@sisaluguel.com',   'E-mail de contato'),
('fine_percentage',     '2',                         'Percentual de multa por atraso (%)'),
('interest_percentage', '1',                         'Percentual de juros mensais (%)'),
('currency',            'BRL',                       'Moeda padrÃ£o'),
('items_per_page',      '15',                        'Itens por pÃ¡gina nas listagens');

-- ImÃ³vel demo
INSERT IGNORE INTO `imoveis`
  (`id`,`proprietario_id`,`titulo`,`endereco`,`numero`,`bairro`,`cidade`,`estado`,`cep`,
   `tipo`,`quartos`,`banheiros`,`vagas`,`area`,`valor_aluguel`,`valor_deposito`,`status`)
VALUES
  (1, 2, 'Apartamento Centro', 'Rua das Flores', '100', 'Centro',
   'SÃ£o Paulo', 'SP', '01310-100', 'apartment', 2, 1, 1, 65.00, 2500.00, 5000.00, 'rented');

-- Contrato demo
INSERT IGNORE INTO `contratos`
  (`id`,`imovel_id`,`proprietario_id`,`inquilino_id`,`data_inicio`,`data_fim`,
   `valor_aluguel`,`valor_deposito`,`dia_pagamento`,`status`)
VALUES
  (1, 1, 2, 3, '2024-01-01', '2025-12-31', 2500.00, 5000.00, 10, 'active');

-- Boletos demo
INSERT IGNORE INTO `boletos`
  (`contrato_id`,`mes_referencia`,`data_vencimento`,`valor`,`valor_total`,`status`)
VALUES
  (1,'2024-01','2024-01-10',2500.00,2500.00,'paid'),
  (1,'2024-02','2024-02-10',2500.00,2500.00,'paid'),
  (1,'2024-03','2024-03-10',2500.00,2500.00,'paid'),
  (1,'2024-04','2024-04-10',2500.00,2500.00,'overdue'),
  (1,'2024-05','2024-05-10',2500.00,2500.00,'pending');


