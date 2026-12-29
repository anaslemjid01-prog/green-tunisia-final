ALTER TABLE benevole
  ADD COLUMN id_user int(11) DEFAULT NULL,
  ADD UNIQUE KEY uq_benevole_user (id_user),
  ADD CONSTRAINT fk_benevole_user
    FOREIGN KEY (id_user) REFERENCES utilisateur (id_user)
    ON DELETE SET NULL ON UPDATE CASCADE;

INSERT INTO role (nom_role, description)
SELECT 'Bénévole', 'Compte bénévole sans accès au back-office'
WHERE NOT EXISTS (SELECT 1 FROM role WHERE nom_role = 'Bénévole');