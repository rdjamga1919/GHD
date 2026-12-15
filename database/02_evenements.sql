CREATE OR REPLACE SQL SECURITY INVOKER VIEW Vue_evenement_places AS
SELECT e.id_evenement, e.nombre_place,
       (e.date_heure_evenement <= NOW()) AS passe,
       COUNT(i.ref_utilisateur) AS nb_inscrits,
       GREATEST(0, e.nombre_place - COUNT(i.ref_utilisateur)) AS places_restantes
FROM Evenement e
         LEFT JOIN S_inscrire i ON i.ref_evenement = e.id_evenement
GROUP BY e.id_evenement, e.nombre_place, e.date_heure_evenement;

DELIMITER $$
CREATE TRIGGER verifier_date_inscription_evenement
    BEFORE INSERT ON S_inscrire
    FOR EACH ROW
BEGIN
    DECLARE debut DATETIME;
    SELECT date_heure_evenement INTO debut
    FROM Evenement WHERE id_evenement = NEW.ref_evenement FOR UPDATE;
    IF debut <= NOW() THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Inscription impossible : événement terminé.';
    END IF;
END$$
DELIMITER ;
