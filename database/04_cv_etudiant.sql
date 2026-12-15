-- À appliquer une seule fois après l’import du schéma GHD.
CREATE TABLE Cv_profil (
    ref_utilisateur INT PRIMARY KEY,
    pdf MEDIUMBLOB NOT NULL,
    FOREIGN KEY (ref_utilisateur) REFERENCES Etudiant(ref_utilisateur) ON DELETE CASCADE
) ENGINE=InnoDB;

ALTER TABLE Candidature
    ADD COLUMN cv_pdf MEDIUMBLOB NULL,
    ADD COLUMN cv_ref_entreprise INT NULL,
    ADD FOREIGN KEY (cv_ref_entreprise) REFERENCES Entreprise(id_entreprise) ON DELETE SET NULL;
