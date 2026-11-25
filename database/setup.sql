-- Demo schema reconstructed from the checked-in PHP queries and academic model.
CREATE DATABASE IF NOT EXISTS snackify_database CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE snackify_database;

CREATE TABLE IF NOT EXISTS amministratori_accesso (
    codice_identificativo_amministratore INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(254) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS clienti_registrati (
    codice_identificativo_utente INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cognome VARCHAR(100) NOT NULL,
    data_nascita DATE NOT NULL,
    indirizzo_domicilio VARCHAR(255) NOT NULL,
    numero_telefono VARCHAR(30),
    indirizzo_mail VARCHAR(254) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS prodotti_registrati (
    codice_identificativo_prodotto VARCHAR(32) PRIMARY KEY,
    nome_prodotto VARCHAR(150) NOT NULL,
    tipologia_prodotto VARCHAR(100) NOT NULL,
    prezzo_prodotto_€ DECIMAL(9,2) NOT NULL CHECK (prezzo_prodotto_€ >= 0),
    descrizione_prodotto TEXT,
    disponibilita INT UNSIGNED NOT NULL DEFAULT 25
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS prenotazioni (
    codice_identificativo_prenotazione VARCHAR(32) PRIMARY KEY DEFAULT '',
    codice_identificativo_utente INT UNSIGNED NOT NULL,
    nominativo_prenotazione VARCHAR(205) NOT NULL,
    descrizione_prenotazione TEXT NOT NULL,
    FOREIGN KEY (codice_identificativo_utente)
        REFERENCES clienti_registrati (codice_identificativo_utente) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS feedback_generali (
    codice_identificativo_feedback VARCHAR(32) PRIMARY KEY DEFAULT '',
    codice_identificativo_utente INT UNSIGNED NOT NULL,
    tipologia_feedback VARCHAR(100) NOT NULL,
    descrizione_feedback TEXT NOT NULL,
    FOREIGN KEY (codice_identificativo_utente)
        REFERENCES clienti_registrati (codice_identificativo_utente) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS lista_acquisti (
    codice_identificativo_acquisto VARCHAR(32) PRIMARY KEY,
    data_acquisto DATE NOT NULL,
    codice_identificativo_utente INT UNSIGNED NOT NULL,
    codice_identificativo_prodotto VARCHAR(32),
    quantita_prodotto INT UNSIGNED NOT NULL CHECK (quantita_prodotto > 0),
    prezzo_totale_€ DECIMAL(12,2) NOT NULL CHECK (prezzo_totale_€ >= 0),
    FOREIGN KEY (codice_identificativo_utente)
        REFERENCES clienti_registrati (codice_identificativo_utente) ON DELETE CASCADE,
    FOREIGN KEY (codice_identificativo_prodotto)
        REFERENCES prodotti_registrati (codice_identificativo_prodotto) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE SEQUENCE IF NOT EXISTS prenotazioni_seq START WITH 1 MAXVALUE 99999999;
CREATE SEQUENCE IF NOT EXISTS feedback_seq START WITH 1 MAXVALUE 99999999;

CREATE TRIGGER IF NOT EXISTS prenotazioni_id BEFORE INSERT ON prenotazioni FOR EACH ROW
    SET NEW.codice_identificativo_prenotazione = IF(NEW.codice_identificativo_prenotazione = '',
        CONCAT('P', LPAD(NEXT VALUE FOR prenotazioni_seq, 8, '0')), NEW.codice_identificativo_prenotazione);
CREATE TRIGGER IF NOT EXISTS feedback_id BEFORE INSERT ON feedback_generali FOR EACH ROW
    SET NEW.codice_identificativo_feedback = IF(NEW.codice_identificativo_feedback = '',
        CONCAT('F', LPAD(NEXT VALUE FOR feedback_seq, 8, '0')), NEW.codice_identificativo_feedback);

INSERT IGNORE INTO prodotti_registrati
    (codice_identificativo_prodotto, nome_prodotto, tipologia_prodotto, prezzo_prodotto_€, descrizione_prodotto)
VALUES
    ('CIP001', 'Patatine al rosmarino', 'Snack', 1.50, 'Patatine croccanti aromatizzate al rosmarino.'),
    ('CIP002', 'Barretta al cacao', 'Snack', 1.80, 'Barretta ai cereali e al cacao.'),
    ('CIP003', 'Acqua naturale', 'Beverage', 0.80, 'Acqua naturale, bottiglia da 500 ml.'),
    ('CIP004', 'Tè freddo al limone', 'Beverage', 1.70, 'Tè al limone, bottiglia da 330 ml.');

-- Upgrade existing development databases without replacing products or orders.
ALTER TABLE prodotti_registrati ADD COLUMN IF NOT EXISTS disponibilita INT UNSIGNED NOT NULL DEFAULT 25;
