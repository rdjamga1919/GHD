-- Réponses imbriquées du forum (ticket fix/forum-actions-publications)
-- À exécuter UNE SEULE fois sur ghd_hsp2.
-- Les réponses existantes reçoivent NULL : ce sont des réponses directes à la publication.
-- ON DELETE CASCADE : filet de sécurité en base. L'application refuse déjà de supprimer
-- une réponse qui a des réponses rattachées.

ALTER TABLE Reponse_forum
    ADD COLUMN ref_reponse_parent INT NULL DEFAULT NULL AFTER ref_utilisateur,
    ADD KEY idx_reponse_parent (ref_reponse_parent),
    ADD CONSTRAINT fk_reponse_parent
        FOREIGN KEY (ref_reponse_parent) REFERENCES Reponse_forum (id_reponse)
        ON DELETE CASCADE ON UPDATE CASCADE;
