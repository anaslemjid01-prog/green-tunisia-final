ALTER TABLE article
    ADD COLUMN IF NOT EXISTS vues INT(11) NOT NULL DEFAULT 0;

CREATE TABLE IF NOT EXISTS avis (
    id_avis INT(11) NOT NULL AUTO_INCREMENT,
    id_article INT(11) NOT NULL,
    visiteur CHAR(32) NOT NULL,
    note TINYINT(4) NOT NULL,
    PRIMARY KEY (id_avis),
    UNIQUE KEY uq_avis_article_visiteur (id_article, visiteur),
    CONSTRAINT chk_avis_note CHECK (note BETWEEN 1 AND 5),
    CONSTRAINT fk_avis_article
        FOREIGN KEY (id_article) REFERENCES article (id_article) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS commentaire (
    id_commentaire INT(11) NOT NULL AUTO_INCREMENT,
    id_article INT(11) NOT NULL,
    auteur VARCHAR(60) NOT NULL,
    contenu VARCHAR(1000) NOT NULL,
    date_commentaire DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_commentaire),
    KEY idx_commentaire_article (id_article),
    CONSTRAINT fk_commentaire_article
        FOREIGN KEY (id_article) REFERENCES article (id_article) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
