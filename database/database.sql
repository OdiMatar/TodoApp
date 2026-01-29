DROP DATABASE IF EXISTS todolist;
CREATE DATABASE todolist;
USE todolist;

-- Categorieën
CREATE TABLE categorieen (
    Id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    UserId          BIGINT UNSIGNED NOT NULL,
    Naam            VARCHAR(120) NOT NULL,
    kleur_hex       VARCHAR(7) NULL,
    IsActief        BIT NOT NULL DEFAULT 1,
    Opmerking       VARCHAR(255) NULL,
    AangemaaktDatum DATETIME(6) NOT NULL DEFAULT NOW(6),
    GewijzigdDatum  DATETIME(6) NOT NULL DEFAULT NOW(6) ON UPDATE NOW(6),
    
    CONSTRAINT fk_categorieen_users
        FOREIGN KEY (UserId) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- Taken
CREATE TABLE taken (
    Id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    UserId          BIGINT UNSIGNED NOT NULL,
    CategorieId     INT UNSIGNED NULL,
    Titel           VARCHAR(200) NOT NULL,
    Omschrijving    VARCHAR(250) NULL,
    Status          ENUM('todo','in_progress','done') NOT NULL DEFAULT 'todo',
    Startdatum      DATE NULL,
    Einddatum       DATE NULL,
    Prioriteit      ENUM('laag','normaal','hoog') NOT NULL DEFAULT 'normaal',
    Verwijderd_op   DATETIME NULL,
    IsActief        BIT NOT NULL DEFAULT 1,
    Opmerking       VARCHAR(255) NULL,
    AangemaaktDatum DATETIME(6) NOT NULL DEFAULT NOW(6),
    GewijzigdDatum  DATETIME(6) NOT NULL DEFAULT NOW(6) ON UPDATE NOW(6),
    
    CONSTRAINT fk_taken_users
        FOREIGN KEY (UserId) REFERENCES users(id)
        ON DELETE CASCADE,
        
    CONSTRAINT fk_taken_categorieen
        FOREIGN KEY (CategorieId) REFERENCES categorieen(Id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

-- Subtaken
CREATE TABLE subtaken (
    Id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    TaakId          INT UNSIGNED NOT NULL,
    Titel           VARCHAR(200) NOT NULL,
    IsVoltooid      BIT NOT NULL DEFAULT 0,
    VoltooidOp      DATETIME NULL,
    sortering       INT NOT NULL DEFAULT 0,
    IsActief        BIT NOT NULL DEFAULT 1,
    Opmerking       VARCHAR(255) NULL,
    AangemaaktDatum DATETIME(6) NOT NULL DEFAULT NOW(6),
    GewijzigdDatum  DATETIME(6) NOT NULL DEFAULT NOW(6) ON UPDATE NOW(6),
    
    CONSTRAINT fk_subtaken_taken
        FOREIGN KEY (TaakId) REFERENCES taken(Id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- API tokens
CREATE TABLE api_tokens (
    Id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    UserId              BIGINT UNSIGNED NOT NULL,
    Naam                VARCHAR(120) NOT NULL,
    Token_Hash          VARCHAR(255) NOT NULL,
    Laatste_Gebruikt_Op DATETIME NULL,
    Verloopt_Op         DATETIME NULL,
    Is_Ingetrokken      TINYINT(1) NOT NULL DEFAULT 0,
    IsActief            BIT NOT NULL DEFAULT 1,
    Opmerking           VARCHAR(255) NULL,
    AangemaaktDatum     DATETIME(6) NOT NULL DEFAULT NOW(6),
    GewijzigdDatum      DATETIME(6) NOT NULL DEFAULT NOW(6) ON UPDATE NOW(6),
    
    CONSTRAINT fk_api_tokens_users
        FOREIGN KEY (UserId) REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;
