-- À appliquer après 01_affiliation.sql ou le schéma ghd_hsp-4.sql.
CREATE TABLE Demande_rattachement_partenaire (
    id_demande INT AUTO_INCREMENT PRIMARY KEY,
    ref_utilisateur INT NOT NULL,
    ref_entreprise INT NOT NULL,
    statut ENUM('en_attente', 'acceptee', 'refusee') NOT NULL DEFAULT 'en_attente',
    ref_gestionnaire INT NULL,
    creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    decision_le DATETIME NULL,
    demande_active INT GENERATED ALWAYS AS
        (CASE WHEN statut = 'en_attente' THEN ref_utilisateur ELSE NULL END) VIRTUAL,
    UNIQUE KEY uq_rattachement_actif (demande_active),
    FOREIGN KEY (ref_utilisateur) REFERENCES Partenaire(ref_utilisateur) ON DELETE CASCADE,
    FOREIGN KEY (ref_entreprise) REFERENCES Entreprise(id_entreprise) ON DELETE RESTRICT,
    FOREIGN KEY (ref_gestionnaire) REFERENCES Utilisateur(id_utilisateur) ON DELETE SET NULL
) ENGINE=InnoDB;
