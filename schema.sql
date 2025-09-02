CREATE DATABASE IF NOT EXISTS appdb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE appdb;
CREATE TABLE IF NOT EXISTS contacts (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(120)          NOT NULL,
  email        VARCHAR(180)          NOT NULL,
  phone        VARCHAR(20)           NULL,
  birth_date   DATE                  NULL,
  status       ENUM('novo','ativo','inativo') NOT NULL DEFAULT 'novo',
  credit_limit DECIMAL(10,2)         NOT NULL DEFAULT 0.00,
  notes        TEXT                  NULL,
  is_active    TINYINT(1)            NOT NULL DEFAULT 1,
  created_at   TIMESTAMP             NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at   TIMESTAMP             NULL ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_contacts_email (email),
  KEY idx_contacts_status (status),
  KEY idx_contacts_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
