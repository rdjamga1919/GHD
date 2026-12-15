-- Migration forum : deux espaces (generale, professionnels)
-- À exécuter AVANT de récupérer le code. Exporter la base avant.

START TRANSACTION;

ALTER TABLE canal_forum
MODIFY acces ENUM('generale','etudiants','medecins','professionnels') NOT NULL DEFAULT 'generale';

UPDATE canal_forum SET acces = 'professionnels' WHERE acces = 'medecins';

-- Remplacer 1 par l'id d'un canal 'generale' existant
SET @cible = 1;
UPDATE post_forum p
JOIN canal_forum c ON c.id_canal = p.ref_canal
SET p.ref_canal = @cible
WHERE c.acces = 'etudiants';

DELETE FROM canal_forum WHERE acces = 'etudiants'
AND id_canal NOT IN (SELECT DISTINCT ref_canal FROM post_forum);

COMMIT;

ALTER TABLE canal_forum
MODIFY acces ENUM('generale','professionnels') NOT NULL DEFAULT 'generale';