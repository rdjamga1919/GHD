-- Sur une copie de GHD, avant le PHP. Les ALTER TABLE ne sont pas annulables par ROLLBACK.
ALTER TABLE Etudiant MODIFY ref_etablissement INT NULL;
ALTER TABLE Partenaire MODIFY ref_entreprise INT NULL;

CREATE TABLE Demande_structure (
                                   id_demande INT AUTO_INCREMENT PRIMARY KEY,
                                   ref_utilisateur INT NOT NULL,
                                   type_structure ENUM('etablissement','entreprise') NOT NULL,
                                   nom VARCHAR(150) NOT NULL,
                                   adresse VARCHAR(255) NOT NULL,
                                   site_web VARCHAR(255) NOT NULL,
                                   statut ENUM('en_attente','acceptee','refusee') NOT NULL DEFAULT 'en_attente',
                                   creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                                   demande_active INT GENERATED ALWAYS AS
                                       (CASE WHEN statut='en_attente' THEN ref_utilisateur ELSE NULL END) VIRTUAL,
                                   UNIQUE KEY une_demande (demande_active),
                                   FOREIGN KEY (ref_utilisateur) REFERENCES Utilisateur(id_utilisateur) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
