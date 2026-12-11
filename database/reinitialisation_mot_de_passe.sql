-- =========================================================
-- Table de gestion des jetons temporaires de réinitialisation
-- Projet GDH (base gdh_hsp)
-- =========================================================

USE gdh_hsp;

CREATE TABLE IF NOT EXISTS reinitialisation_mot_de_passe (
                                                             id              INT AUTO_INCREMENT PRIMARY KEY,
                                                             utilisateur_id  INT NOT NULL,
                                                             token_hash      CHAR(64) NOT NULL,
    date_expiration DATETIME NOT NULL,
    utilise_le      DATETIME DEFAULT NULL,
    cree_le         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_reinit_token_hash (token_hash),
    KEY idx_reinit_utilisateur_id (utilisateur_id),
    KEY idx_reinit_date_expiration (date_expiration),
    CONSTRAINT fk_reinit_mdp_utilisateur
    FOREIGN KEY (utilisateur_id) REFERENCES Utilisateur(id_utilisateur)
    ON DELETE CASCADE ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;