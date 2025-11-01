SET GLOBAL time_zone = '-03:00';

SET time_zone = '-03:00';

DROP DATABASE IF EXISTS flowpay;

CREATE DATABASE flowpay CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;

USE flowpay;

DROP TABLE IF EXISTS users;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dadopessoal VARCHAR(255) NOT NULL,
    document VARCHAR(14) NOT NULL UNIQUE,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    password_encrypt LONGTEXT NOT NULL,
    user_type ENUM('common', 'merchant', 'admin') NOT NULL DEFAULT 'common',
    created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_by INT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_by INT NULL,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (created_by) REFERENCES users (id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by) REFERENCES users (id) ON DELETE SET NULL,
    FOREIGN KEY (deleted_by) REFERENCES users (id) ON DELETE SET NULL,
    INDEX idx_document (document),
    INDEX idx_username (username),
    INDEX idx_email (email),
    INDEX idx_user_type (user_type),
    INDEX idx_created_by (created_by),
    INDEX idx_updated_by (updated_by),
    INDEX idx_deleted_by (deleted_by)
) ENGINE = InnoDB CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;

DROP TABLE IF EXISTS wallets;

CREATE TABLE IF NOT EXISTS wallets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    balance DECIMAL(20, 2) NOT NULL DEFAULT 0.00,
    last_balance_change_created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_balance_change_updated_by INT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_balance_change_deleted_by INT NULL,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (
        last_balance_change_created_by
    ) REFERENCES users (id) ON DELETE SET NULL,
    FOREIGN KEY (
        last_balance_change_updated_by
    ) REFERENCES users (id) ON DELETE SET NULL,
    FOREIGN KEY (
        last_balance_change_deleted_by
    ) REFERENCES users (id) ON DELETE SET NULL,
    UNIQUE KEY unique_user_wallet (user_id),
    INDEX idx_user_id (user_id),
    INDEX idx_balance_changed_created_by (
        last_balance_change_created_by
    ),
    INDEX idx_balance_changed_updated_by (
        last_balance_change_updated_by
    ),
    INDEX idx_balance_changed_deleted_by (
        last_balance_change_deleted_by
    )
) ENGINE = InnoDB CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;

DROP TABLE IF EXISTS transactions;

CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    status ENUM(
        'pending',
        'completed',
        'failed',
        'reversed'
    ) NOT NULL DEFAULT 'pending',
    external_authorization VARCHAR(255) NULL,
    notification_sent BOOLEAN DEFAULT FALSE,
    transaction_reference VARCHAR(100) NOT NULL UNIQUE,
    reversed_created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reversed_updated_by INT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    reversed_deleted_by INT NULL,
    reversed_at TIMESTAMP NULL,
    FOREIGN KEY (sender_id) REFERENCES users (id),
    FOREIGN KEY (receiver_id) REFERENCES users (id),
    FOREIGN KEY (reversed_created_by) REFERENCES users (id) ON DELETE SET NULL,
    FOREIGN KEY (reversed_updated_by) REFERENCES users (id) ON DELETE SET NULL,
    FOREIGN KEY (reversed_deleted_by) REFERENCES users (id) ON DELETE SET NULL,
    INDEX idx_sender (sender_id),
    INDEX idx_receiver (receiver_id),
    INDEX idx_status (status),
    INDEX idx_reference (transaction_reference),
    INDEX idx_reversed_created_by (reversed_created_by),
    INDEX idx_reversed_updated_by (reversed_updated_by),
    INDEX idx_reversed_deleted_by (reversed_deleted_by),
    CHECK (amount > 0),
    CHECK (sender_id != receiver_id)
) ENGINE = InnoDB CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;

DROP TABLE IF EXISTS recovery;

CREATE TABLE IF NOT EXISTS recovery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    temp_password VARCHAR(255) NULL,
    temp_user VARCHAR(100) NULL,
    recovery_type ENUM(
        'password',
        'username',
        'both'
    ) NOT NULL DEFAULT 'password',
    expires_at TIMESTAMP NOT NULL,
    applied_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_token (token),
    INDEX idx_recovery_type (recovery_type),
    INDEX idx_expires_at (expires_at),
    INDEX idx_applied_at (applied_at)
) ENGINE = InnoDB CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;

DROP TABLE IF EXISTS notifications;

CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    transaction_id INT NULL,
    notification_type ENUM(
        'transaction_sent',
        'transaction_received',
        'transaction_failed',
        'transaction_reversed',
        'account_created',
        'password_changed',
        'login_alert',
        'balance_low',
        'system_maintenance'
    ) NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    sent_via ENUM(
        'email',
        'sms',
        'push',
        'webhook'
    ) NOT NULL DEFAULT 'email',
    external_api_url VARCHAR(500) NULL,
    external_response JSON NULL,
    sent_at TIMESTAMP NULL,
    read_at TIMESTAMP NULL,
    retry_count INT DEFAULT 0,
    max_retries INT DEFAULT 3,
    status ENUM(
        'pending',
        'sending',
        'sent',
        'failed',
        'read'
    ) NOT NULL DEFAULT 'pending',
    created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_by INT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_by INT NULL,
    deleted_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (transaction_id) REFERENCES transactions (id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users (id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by) REFERENCES users (id) ON DELETE SET NULL,
    FOREIGN KEY (deleted_by) REFERENCES users (id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_transaction_id (transaction_id),
    INDEX idx_notification_type (notification_type),
    INDEX idx_status (status),
    INDEX idx_sent_via (sent_via),
    INDEX idx_sent_at (sent_at),
    INDEX idx_created_by (created_by),
    INDEX idx_updated_by (updated_by),
    INDEX idx_deleted_by (deleted_by)
) ENGINE = InnoDB CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;

INSERT INTO
    users
VALUES (
        NULL,
        'Administrador do Sistema',
        '00000000000',
        'admin',
        'admin@flowpay.com',
        'l92Uwh3NAQjkIoA2vkmSVA==',
        '$2y$12$1osSfMyQswE8VXaF3Rxg.eoDPKzC2TvTmrech6H55aZGIVx1rn0de',
        'admin',
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    users
VALUES (
        NULL,
        'Ronaldo Ferreira da Silva',
        '02163573907',
        'ronaldo_silva',
        'koronaldo@gmail.com',
        'toGmxCtoKnKZGLPWCAm0+A==',
        '$2y$12$mAt83gXCtMr3UNUY5xX9x.GAYixykoJmeWXkfcLQS3NpzDaqKHHU2',
        'common',
        1,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    users
VALUES (
        NULL,
        'ECC Serviços Técnicos',
        '00748341000140',
        'ecc_servicos',
        'ronaldo@eccreguladora.com.br',
        'OU/s2nRdbJ5e4ORX/AW/9A==',
        '$2y$12$dmIMYSk3YTdUkwMEo.BIOuNAHDHI4ELehRbwhv8GsnoIqZFVoXIXi',
        'merchant',
        1,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    users
VALUES (
        NULL,
        'Daniel Lopes',
        '61075342370',
        'daniel_lopes',
        'daniel@lopes.com.br',
        'LDh8mnyL6XEl1cpkruLXGw==',
        '$2y$12$5ZUVl46F2EAr7N5anb0hse6cDkCZxNB.PMIDGAeU6jsagIcouZwo.',
        'common',
        1,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    users
VALUES (
        NULL,
        'Lojinha',
        '61075342371',
        'lojinha',
        'contato@lojinha.com.br',
        'EdfJQkm2uZ25AAM4OaCe8A==',
        '$2y$12$FY8nL.AJYbqdjSrtJkEhmOJUtBMkK3LrkPD9r0Z68YSX/7hwB76eK',
        'merchant',
        1,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    users
VALUES (
        NULL,
        'Julio Cesar Santos Ramos',
        '11122233344',
        'julio_ramos',
        'julio@email.com.br',
        'pszCw9B/pmyOVLEZEosU2w==',
        '$2y$12$RkzuG.3zSmHEB2EhrMH3qe77droDPKtqVK6o/ZqRHTK0lcVe1FcZq',
        'common',
        1,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    users
VALUES (
        NULL,
        'Comercio Adm Ltda',
        '55566677788',
        'comercio_adm',
        'contato@comercioadm.com.br',
        'ALnERaDZW+teV/G4L9feMA==',
        '$2y$12$eTKP8Qgju5gPbDF1KnNtq.K5z.fMfZFvQZkDn4AARrRlprYnvBXzK',
        'merchant',
        1,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    wallets
VALUES (
        NULL,
        2,
        1986.00,
        1,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    wallets
VALUES (
        NULL,
        3,
        1986.00,
        1,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    wallets
VALUES (
        NULL,
        4,
        213042.00,
        1,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    wallets
VALUES (
        NULL,
        5,
        8.00,
        1,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    wallets
VALUES (
        NULL,
        6,
        500.00,
        1,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    wallets
VALUES (
        NULL,
        7,
        2500.00,
        1,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    transactions
VALUES (
        NULL,
        2,
        3,
        350.00,
        'completed',
        'AUTH_EXT_001',
        TRUE,
        'TXN_RON_ECC_001',
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    transactions
VALUES (
        NULL,
        3,
        2,
        200.00,
        'completed',
        'AUTH_EXT_002',
        TRUE,
        'TXN_ECC_RON_001',
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    transactions
VALUES (
        NULL,
        4,
        5,
        22.00,
        'completed',
        'AUTH_EXT_003',
        TRUE,
        'TXN_DAN_LOJ_001',
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    transactions
VALUES (
        NULL,
        6,
        7,
        220.00,
        'completed',
        'AUTH_EXT_004',
        TRUE,
        'TXN_JUL_COM_001',
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    notifications
VALUES (
        NULL,
        2,
        1,
        'transaction_sent',
        'Transferência Enviada',
        'Você transferiu R$ 350,00 para ECC Serviços Técnicos',
        'email',
        'https://66ad1f3cb18f3614e3b478f5.mockapi.io/v1/send/email',
        '{"status": "success", "message_id": "MSG001"}',
        CURRENT_TIMESTAMP,
        NULL,
        0,
        3,
        'sent',
        1,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    notifications
VALUES (
        NULL,
        3,
        1,
        'transaction_received',
        'Transferência Recebida',
        'Você recebeu R$ 350,00 de Ronaldo Ferreira da Silva',
        'email',
        'https://66ad1f3cb18f3614e3b478f5.mockapi.io/v1/send/email',
        '{"status": "success", "message_id": "MSG002"}',
        CURRENT_TIMESTAMP,
        NULL,
        0,
        3,
        'sent',
        1,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    notifications
VALUES (
        NULL,
        6,
        4,
        'transaction_sent',
        'Transferência Enviada',
        'Você transferiu R$ 220,00 para Comercio Adm Ltda',
        'email',
        'https://66ad1f3cb18f3614e3b478f5.mockapi.io/v1/send/email',
        '{"status": "success", "message_id": "MSG003"}',
        CURRENT_TIMESTAMP,
        NULL,
        0,
        3,
        'sent',
        1,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );

INSERT INTO
    notifications
VALUES (
        NULL,
        7,
        4,
        'transaction_received',
        'Transferência Recebida',
        'Você recebeu R$ 220,00 de Julio Cesar Santos Ramos',
        'email',
        'https://66ad1f3cb18f3614e3b478f5.mockapi.io/v1/send/email',
        '{"status": "success", "message_id": "MSG004"}',
        CURRENT_TIMESTAMP,
        NULL,
        0,
        3,
        'sent',
        1,
        CURRENT_TIMESTAMP,
        NULL,
        CURRENT_TIMESTAMP,
        NULL,
        NULL
    );