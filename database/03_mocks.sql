-- GHD : importer une fois dans une copie de test uniquement. Mot de passe local : DemoGhd!2026
-- Aucun gestionnaire ajouté. Utiliser le compte gestionnaire de test existant.
START TRANSACTION;
SET @hash = '$2y$12$9.6SF4s1JdqitRdF1vjoSeNWx.YVljgeA.nsjqvgPUImFV2AQSZje';
INSERT INTO Etablissement(nom_etablissement,adresse,site_web)
VALUES ('Institut Démo Horizon','12 rue des Lilas, Paris','https://horizon-ghd.example.test');
SET @ecole = LAST_INSERT_ID();
INSERT INTO Entreprise(nom_entreprise,adresse,site_web)
VALUES ('Santé Démo','5 rue des Roses, Lyon','https://sante-ghd.example.test');
SET @entreprise = LAST_INSERT_ID();
INSERT INTO Utilisateur(nom,prenom,email,mot_de_passe,role,statut) VALUES
                                                                       ('Demo','Lina','lina@ghd.example.test',@hash,'etudiant','actif'),
                                                                       ('Demo','Noa','noa@ghd.example.test',@hash,'etudiant','actif'),
                                                                       ('Demo','Sam','sam@ghd.example.test',@hash,'partenaire','actif'),
                                                                       ('Demo','Alex','alex@ghd.example.test',@hash,'partenaire','actif');
SELECT id_utilisateur INTO @lina FROM Utilisateur WHERE email='lina@ghd.example.test';
SELECT id_utilisateur INTO @noa FROM Utilisateur WHERE email='noa@ghd.example.test';
SELECT id_utilisateur INTO @sam FROM Utilisateur WHERE email='sam@ghd.example.test';
SELECT id_utilisateur INTO @alex FROM Utilisateur WHERE email='alex@ghd.example.test';
INSERT INTO Etudiant(formation,ref_utilisateur,ref_etablissement)
VALUES ('Soins infirmiers',@lina,NULL),('Médecine',@noa,@ecole);
INSERT INTO Partenaire(poste,ref_utilisateur,ref_entreprise)
VALUES ('RH',@sam,NULL),('Direction',@alex,@entreprise);
INSERT INTO Evenement(titre,description,type_evenement,adresse_lieu,nombre_place,date_heure_evenement)
VALUES ('[GHD-DEMO] Dernière place','Test de concurrence','Conférence','Paris',1,DATE_ADD(NOW(),INTERVAL 30 DAY));
SET @evt=LAST_INSERT_ID();
INSERT INTO Organiser(ref_evenement,ref_utilisateur) VALUES (@evt,@alex);
COMMIT;
SELECT @evt AS evenement, @lina AS compte_1, @noa AS compte_2;
