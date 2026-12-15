-- Prérequis : migration des réponses imbriquées déjà appliquée.
ALTER TABLE Evenement ADD archive_le DATETIME NULL;
ALTER TABLE Canal_forum ADD archive_le DATETIME NULL;
ALTER TABLE Post_forum ADD archive_le DATETIME NULL;
ALTER TABLE Reponse_forum ADD archive_le DATETIME NULL;
CREATE VIEW Ghd_evenements AS SELECT * FROM Evenement WHERE archive_le IS NULL;
CREATE VIEW Ghd_canaux AS SELECT * FROM Canal_forum WHERE archive_le IS NULL;
CREATE VIEW Ghd_posts AS SELECT p.* FROM Post_forum p JOIN Ghd_canaux c ON c.id_canal=p.ref_canal WHERE p.archive_le IS NULL;
-- Profondeur maximale de trois niveaux dans ReponseForumRepository.
CREATE VIEW Ghd_reponses AS SELECT r.* FROM Reponse_forum r
JOIN Ghd_posts p ON p.id_post=r.ref_post
LEFT JOIN Reponse_forum a ON a.id_reponse=r.ref_reponse_parent
LEFT JOIN Reponse_forum b ON b.id_reponse=a.ref_reponse_parent
WHERE r.archive_le IS NULL AND a.archive_le IS NULL AND b.archive_le IS NULL;
