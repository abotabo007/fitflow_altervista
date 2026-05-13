-- ============================================================
-- FitFlow Wellness Studio - DDL
-- ============================================================

CREATE DATABASE IF NOT EXISTS fitflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fitflow;

-- Utenti (sia normali che admin)
CREATE TABLE utenti (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,        -- bcrypt hash
    ruolo       ENUM('utente','admin') NOT NULL DEFAULT 'utente',
    creato_il   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Prodotti / Corsi
CREATE TABLE prodotti (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nome            VARCHAR(150) NOT NULL,
    descrizione     TEXT,
    prezzo          DECIMAL(8,2) NOT NULL DEFAULT 0.00,
    istruttore      VARCHAR(100),
    orari           VARCHAR(200),
    intensita       ENUM('bassa','media','alta') NOT NULL DEFAULT 'media',
    immagine_url    VARCHAR(500),
    disponibile     TINYINT(1) NOT NULL DEFAULT 1,
    creato_il       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Acquisti
CREATE TABLE acquisti (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    utente_id   INT NOT NULL,
    prodotto_id INT NOT NULL,
    quantita    INT NOT NULL DEFAULT 1,
    acquistato_il DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utente_id)  REFERENCES utenti(id)   ON DELETE CASCADE,
    FOREIGN KEY (prodotto_id) REFERENCES prodotti(id) ON DELETE CASCADE
) ENGINE=InnoDB;
