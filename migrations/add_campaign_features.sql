ALTER TABLE campagne
    ADD COLUMN IF NOT EXISTS type_campagne ENUM('Nettoyage', 'Plantation', 'Sensibilisation') NULL,
    ADD COLUMN IF NOT EXISTS capacite_max INT(11) NULL,
    ADD COLUMN IF NOT EXISTS statut ENUM('Planifiee', 'En cours', 'Terminee', 'Annulee') NOT NULL DEFAULT 'Planifiee',
    ADD COLUMN IF NOT EXISTS created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;

ALTER TABLE participation
    ADD COLUMN IF NOT EXISTS statut ENUM('En attente', 'Confirmee', 'Annulee') NULL DEFAULT NULL,
    ADD COLUMN IF NOT EXISTS commentaire VARCHAR(255) NULL;

UPDATE participation
SET statut = 'Confirmee'
WHERE statut IS NULL;

ALTER TABLE participation
    MODIFY COLUMN statut ENUM('En attente', 'Confirmee', 'Annulee') NOT NULL DEFAULT 'En attente';
