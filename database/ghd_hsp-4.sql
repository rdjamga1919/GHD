-- GHD-HSP — MySQL 8 — importer dans une base vide sélectionnée.
-- Schéma, canaux de référence et spécialités. Aucun compte préinstallé.

-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
--

-- --------------------------------------------------------

--
-- Table structure for table `canal_forum`
--

CREATE TABLE `canal_forum` (
                               `id_canal` int NOT NULL,
                               `nom_canal` varchar(100) NOT NULL,
                               `acces` enum('generale','professionnels') NOT NULL DEFAULT 'generale',
                               `description` varchar(1000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `canal_forum`
--



INSERT INTO `canal_forum` (`id_canal`, `nom_canal`, `acces`, `description`) VALUES
                                                                                (1, 'Général', 'generale', NULL),
                                                                                (2, 'Médecins', 'professionnels', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `Candidature`
--

CREATE TABLE `Candidature` (
                               `id_candidature` int NOT NULL,
                               `motivation` text NOT NULL,
                               `date_candidature` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                               `statut` enum('en_attente','accepte','bloque') NOT NULL DEFAULT 'en_attente',
                               `ref_utilisateur` int NOT NULL,
                               `ref_offre` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Candidature`
--



-- --------------------------------------------------------

--
-- Table structure for table `Demande_contact`
--

CREATE TABLE `Demande_contact` (
                                   `id_demande` int NOT NULL,
                                   `nom_expediteur` varchar(150) NOT NULL,
                                   `email_expediteur` varchar(150) NOT NULL,
                                   `sujet` varchar(150) NOT NULL,
                                   `message` text NOT NULL,
                                   `date_d_envoi` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                                   `ref_utilisateur` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Demande_etablissement`
--

CREATE TABLE `Demande_etablissement` (
                                         `id_demande` int NOT NULL,
                                         `ref_etudiant` int NOT NULL,
                                         `nom_etablissement` varchar(150) NOT NULL,
                                         `adresse` varchar(255) NOT NULL,
                                         `site_web` varchar(255) DEFAULT NULL,
                                         `statut` enum('en_attente','acceptee','refusee') NOT NULL DEFAULT 'en_attente',
                                         `date_demande` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `Demande_structure`
--

CREATE TABLE `Demande_structure` (
                                     `id_demande` int NOT NULL,
                                     `ref_utilisateur` int NOT NULL,
                                     `type_structure` enum('etablissement','entreprise') NOT NULL,
                                     `nom` varchar(150) NOT NULL,
                                     `adresse` varchar(255) NOT NULL,
                                     `site_web` varchar(255) NOT NULL,
                                     `statut` enum('en_attente','acceptee','refusee') NOT NULL DEFAULT 'en_attente',
                                     `creation` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                                     `demande_active` int GENERATED ALWAYS AS ((case when (`statut` = _utf8mb4'en_attente') then `ref_utilisateur` else NULL end)) VIRTUAL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Demande_structure`
--



-- --------------------------------------------------------

--
-- Table structure for table `Enseigner`
--

CREATE TABLE `Enseigner` (
                             `ref_etablissement` int NOT NULL,
                             `ref_medecin` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Enseigner`
--



-- --------------------------------------------------------

--
-- Table structure for table `Entreprise`
--

CREATE TABLE `Entreprise` (
                              `id_entreprise` int NOT NULL,
                              `nom_entreprise` varchar(150) NOT NULL,
                              `adresse` varchar(255) NOT NULL,
                              `site_web` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Entreprise`
--



-- --------------------------------------------------------

--
-- Table structure for table `Etablissement`
--

CREATE TABLE `Etablissement` (
                                 `id_etablissement` int NOT NULL,
                                 `nom_etablissement` varchar(150) NOT NULL,
                                 `adresse` varchar(255) NOT NULL,
                                 `site_web` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Etablissement`
--



-- --------------------------------------------------------

--
-- Table structure for table `Etudiant`
--

CREATE TABLE `Etudiant` (
                            `id_etudiant` int NOT NULL,
                            `cv_etudiant` varchar(255) DEFAULT NULL,
                            `formation` varchar(150) NOT NULL,
                            `ref_utilisateur` int NOT NULL,
                            `ref_etablissement` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Etudiant`
--



-- --------------------------------------------------------

--
-- Table structure for table `Evenement`
--

CREATE TABLE `Evenement` (
                             `id_evenement` int NOT NULL,
                             `titre` varchar(150) NOT NULL,
                             `description` text NOT NULL,
                             `type_evenement` varchar(100) NOT NULL,
                             `adresse_lieu` varchar(255) NOT NULL,
                             `element_requis` varchar(255) DEFAULT NULL,
                             `nombre_place` int NOT NULL,
                             `date_heure_evenement` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Evenement`
--



-- --------------------------------------------------------

--
-- Table structure for table `Exercer`
--

CREATE TABLE `Exercer` (
                           `ref_medecin` int NOT NULL,
                           `ref_hopital` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Exercer`
--



-- --------------------------------------------------------

--
-- Table structure for table `Hopital`
--

CREATE TABLE `Hopital` (
                           `id_hopital` int NOT NULL,
                           `nom_hopital` varchar(150) NOT NULL,
                           `commune` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Hopital`
--



-- --------------------------------------------------------

--
-- Table structure for table `Medecin`
--

CREATE TABLE `Medecin` (
                           `id_medecin` int NOT NULL,
                           `numero_rpps` varchar(20) NOT NULL,
                           `ref_utilisateur` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Medecin`
--



-- --------------------------------------------------------

--
-- Table structure for table `Offre`
--

CREATE TABLE `Offre` (
                         `id_offre` int NOT NULL,
                         `titre` varchar(150) NOT NULL,
                         `description` text NOT NULL,
                         `missions` text NOT NULL,
                         `salaire` decimal(10,2) DEFAULT NULL,
                         `type_d_offre` enum('stage','alternance','cdd','cdi') NOT NULL,
                         `etat` enum('ouverte','fermee') NOT NULL DEFAULT 'ouverte',
                         `date_publication` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                         `ref_utilisateur` int NOT NULL,
                         `ref_entreprise` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Offre`
--



-- --------------------------------------------------------

--
-- Table structure for table `Organiser`
--

CREATE TABLE `Organiser` (
                             `ref_evenement` int NOT NULL,
                             `ref_utilisateur` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Organiser`
--



-- --------------------------------------------------------

--
-- Table structure for table `Partenaire`
--

CREATE TABLE `Partenaire` (
                              `id_partenaire` int NOT NULL,
                              `poste` varchar(100) NOT NULL,
                              `ref_utilisateur` int NOT NULL,
                              `ref_entreprise` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Partenaire`
--



-- --------------------------------------------------------

--
-- Table structure for table `Posseder`
--

CREATE TABLE `Posseder` (
                            `ref_medecin` int NOT NULL,
                            `ref_specialite` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Posseder`
--



-- --------------------------------------------------------

--
-- Table structure for table `Post_forum`
--

CREATE TABLE `Post_forum` (
                              `id_post` int NOT NULL,
                              `titre` varchar(150) NOT NULL,
                              `contenu` text NOT NULL,
                              `date_heure_creation` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                              `ref_canal` int NOT NULL,
                              `ref_utilisateur` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Post_forum`
--



-- --------------------------------------------------------

--
-- Table structure for table `reinitialisation_mot_de_passe`
--

CREATE TABLE `reinitialisation_mot_de_passe` (
                                                 `id` int NOT NULL,
                                                 `utilisateur_id` int NOT NULL,
                                                 `token_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
                                                 `date_expiration` datetime NOT NULL,
                                                 `utilise_le` datetime DEFAULT NULL,
                                                 `cree_le` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reinitialisation_mot_de_passe`
--



-- --------------------------------------------------------

--
-- Table structure for table `Reponse_forum`
--

CREATE TABLE `Reponse_forum` (
                                 `id_reponse` int NOT NULL,
                                 `contenu` text NOT NULL,
                                 `date_heure_reponse` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                                 `ref_post` int NOT NULL,
                                 `ref_utilisateur` int NOT NULL,
                                 `ref_reponse_parent` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Reponse_forum`
--



-- --------------------------------------------------------

--
-- Table structure for table `Specialite`
--

CREATE TABLE `Specialite` (
                              `id_specialite` int NOT NULL,
                              `libelle_specialite` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Specialite`
--

INSERT INTO `Specialite` (`id_specialite`, `libelle_specialite`) VALUES
                                                                     (18, 'Anesthésiologue'),
                                                                     (1, 'Cardiologue'),
                                                                     (17, 'Chirurgien orthopédique'),
                                                                     (4, 'Dermatologue'),
                                                                     (9, 'Endocrinologue'),
                                                                     (3, 'Gastroentérologue'),
                                                                     (11, 'Gynécologue'),
                                                                     (15, 'Hématologue'),
                                                                     (20, 'Médecin généraliste'),
                                                                     (19, 'Médecin interne'),
                                                                     (14, 'Néphrologue'),
                                                                     (2, 'Neurologue'),
                                                                     (6, 'Oncologue'),
                                                                     (10, 'Ophtalmologue'),
                                                                     (16, 'Oto-rhino-laryngologue'),
                                                                     (5, 'Pédiatrie'),
                                                                     (7, 'Pneumologue'),
                                                                     (12, 'Psychiatre'),
                                                                     (8, 'Rhumatologue'),
                                                                     (13, 'Urologue');

-- --------------------------------------------------------

--
-- Table structure for table `S_inscrire`
--

CREATE TABLE `S_inscrire` (
                              `ref_evenement` int NOT NULL,
                              `ref_utilisateur` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `S_inscrire`
--



--
-- Triggers `S_inscrire`
--
DELIMITER $$
CREATE TRIGGER `verifier_date_inscription_evenement` BEFORE INSERT ON `S_inscrire` FOR EACH ROW BEGIN
    DECLARE debut DATETIME;
    SELECT date_heure_evenement INTO debut
    FROM Evenement WHERE id_evenement = NEW.ref_evenement FOR UPDATE;
    IF debut <= NOW() THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Inscription impossible : événement terminé.';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `Utilisateur`
--

CREATE TABLE `Utilisateur` (
                               `id_utilisateur` int NOT NULL,
                               `nom` varchar(100) NOT NULL,
                               `prenom` varchar(100) NOT NULL,
                               `email` varchar(150) NOT NULL,
                               `mot_de_passe` varchar(255) NOT NULL,
                               `date_creation` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                               `role` enum('etudiant','medecin','partenaire','gestionnaire') NOT NULL,
                               `statut` enum('en_attente','actif','bloque') NOT NULL DEFAULT 'en_attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `Utilisateur`
--



-- --------------------------------------------------------

--
-- Stand-in structure for view `vue_evenement_places`
-- (See below for the actual view)
--
CREATE TABLE `vue_evenement_places` (
                                        `id_evenement` int
    ,`nb_inscrits` bigint
    ,`nombre_place` int
    ,`passe` int
    ,`places_restantes` bigint
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `canal_forum`
--
ALTER TABLE `canal_forum`
    ADD PRIMARY KEY (`id_canal`);

--
-- Indexes for table `Candidature`
--
ALTER TABLE `Candidature`
    ADD PRIMARY KEY (`id_candidature`),
    ADD UNIQUE KEY `uq_candidature_utilisateur_offre` (`ref_utilisateur`,`ref_offre`),
    ADD KEY `fk_candidature_offre` (`ref_offre`);

--
-- Indexes for table `Demande_contact`
--
ALTER TABLE `Demande_contact`
    ADD PRIMARY KEY (`id_demande`),
    ADD KEY `fk_demande_contact_utilisateur` (`ref_utilisateur`);

--
-- Indexes for table `Demande_etablissement`
--
ALTER TABLE `Demande_etablissement`
    ADD PRIMARY KEY (`id_demande`),
    ADD KEY `fk_demande_etudiant` (`ref_etudiant`);

--
-- Indexes for table `Demande_structure`
--
ALTER TABLE `Demande_structure`
    ADD PRIMARY KEY (`id_demande`),
    ADD UNIQUE KEY `une_demande` (`demande_active`),
    ADD KEY `fk_demande_utilisateur` (`ref_utilisateur`);

--
-- Indexes for table `Enseigner`
--
ALTER TABLE `Enseigner`
    ADD PRIMARY KEY (`ref_etablissement`,`ref_medecin`),
    ADD KEY `fk_enseigner_medecin` (`ref_medecin`);

--
-- Indexes for table `Entreprise`
--
ALTER TABLE `Entreprise`
    ADD PRIMARY KEY (`id_entreprise`),
    ADD UNIQUE KEY `uq_entreprise_site` (`site_web`);

--
-- Indexes for table `Etablissement`
--
ALTER TABLE `Etablissement`
    ADD PRIMARY KEY (`id_etablissement`),
    ADD UNIQUE KEY `uq_etablissement_site` (`site_web`);

--
-- Indexes for table `Etudiant`
--
ALTER TABLE `Etudiant`
    ADD PRIMARY KEY (`id_etudiant`),
    ADD UNIQUE KEY `uq_etudiant_utilisateur` (`ref_utilisateur`),
    ADD KEY `fk_etudiant_etablissement` (`ref_etablissement`);

--
-- Indexes for table `Evenement`
--
ALTER TABLE `Evenement`
    ADD PRIMARY KEY (`id_evenement`);

--
-- Indexes for table `Exercer`
--
ALTER TABLE `Exercer`
    ADD PRIMARY KEY (`ref_medecin`,`ref_hopital`),
    ADD KEY `fk_exercer_hopital` (`ref_hopital`);

--
-- Indexes for table `Hopital`
--
ALTER TABLE `Hopital`
    ADD PRIMARY KEY (`id_hopital`);

--
-- Indexes for table `Medecin`
--
ALTER TABLE `Medecin`
    ADD PRIMARY KEY (`id_medecin`),
    ADD UNIQUE KEY `uq_medecin_rpps` (`numero_rpps`),
    ADD UNIQUE KEY `uq_medecin_utilisateur` (`ref_utilisateur`);

--
-- Indexes for table `Offre`
--
ALTER TABLE `Offre`
    ADD PRIMARY KEY (`id_offre`),
    ADD KEY `fk_offre_utilisateur` (`ref_utilisateur`),
    ADD KEY `fk_offre_entreprise` (`ref_entreprise`);

--
-- Indexes for table `Organiser`
--
ALTER TABLE `Organiser`
    ADD PRIMARY KEY (`ref_evenement`,`ref_utilisateur`),
    ADD KEY `fk_organiser_utilisateur` (`ref_utilisateur`);

--
-- Indexes for table `Partenaire`
--
ALTER TABLE `Partenaire`
    ADD PRIMARY KEY (`id_partenaire`),
    ADD UNIQUE KEY `uq_partenaire_utilisateur` (`ref_utilisateur`),
    ADD KEY `fk_partenaire_entreprise` (`ref_entreprise`);

--
-- Indexes for table `Posseder`
--
ALTER TABLE `Posseder`
    ADD PRIMARY KEY (`ref_medecin`,`ref_specialite`),
    ADD KEY `fk_posseder_specialite` (`ref_specialite`);

--
-- Indexes for table `Post_forum`
--
ALTER TABLE `Post_forum`
    ADD PRIMARY KEY (`id_post`),
    ADD KEY `fk_post_canal` (`ref_canal`),
    ADD KEY `fk_post_utilisateur` (`ref_utilisateur`);

--
-- Indexes for table `reinitialisation_mot_de_passe`
--
ALTER TABLE `reinitialisation_mot_de_passe`
    ADD PRIMARY KEY (`id`),
    ADD UNIQUE KEY `uq_reinit_token_hash` (`token_hash`),
    ADD KEY `idx_reinit_utilisateur_id` (`utilisateur_id`),
    ADD KEY `idx_reinit_date_expiration` (`date_expiration`);

--
-- Indexes for table `Reponse_forum`
--
ALTER TABLE `Reponse_forum`
    ADD PRIMARY KEY (`id_reponse`),
    ADD KEY `fk_reponse_post` (`ref_post`),
    ADD KEY `fk_reponse_utilisateur` (`ref_utilisateur`),
    ADD KEY `idx_reponse_parent` (`ref_reponse_parent`);

--
-- Indexes for table `Specialite`
--
ALTER TABLE `Specialite`
    ADD PRIMARY KEY (`id_specialite`),
    ADD UNIQUE KEY `uq_specialite_libelle` (`libelle_specialite`);

--
-- Indexes for table `S_inscrire`
--
ALTER TABLE `S_inscrire`
    ADD PRIMARY KEY (`ref_evenement`,`ref_utilisateur`),
    ADD KEY `fk_sinscrire_utilisateur` (`ref_utilisateur`);

--
-- Indexes for table `Utilisateur`
--
ALTER TABLE `Utilisateur`
    ADD PRIMARY KEY (`id_utilisateur`),
    ADD UNIQUE KEY `uq_utilisateur_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `canal_forum`
--
ALTER TABLE `canal_forum`
    MODIFY `id_canal` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `Candidature`
--
ALTER TABLE `Candidature`
    MODIFY `id_candidature` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Demande_contact`
--
ALTER TABLE `Demande_contact`
    MODIFY `id_demande` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Demande_etablissement`
--
ALTER TABLE `Demande_etablissement`
    MODIFY `id_demande` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `Demande_structure`
--
ALTER TABLE `Demande_structure`
    MODIFY `id_demande` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `Entreprise`
--
ALTER TABLE `Entreprise`
    MODIFY `id_entreprise` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `Etablissement`
--
ALTER TABLE `Etablissement`
    MODIFY `id_etablissement` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `Etudiant`
--
ALTER TABLE `Etudiant`
    MODIFY `id_etudiant` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `Evenement`
--
ALTER TABLE `Evenement`
    MODIFY `id_evenement` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `Hopital`
--
ALTER TABLE `Hopital`
    MODIFY `id_hopital` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `Medecin`
--
ALTER TABLE `Medecin`
    MODIFY `id_medecin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `Offre`
--
ALTER TABLE `Offre`
    MODIFY `id_offre` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `Partenaire`
--
ALTER TABLE `Partenaire`
    MODIFY `id_partenaire` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Post_forum`
--
ALTER TABLE `Post_forum`
    MODIFY `id_post` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `reinitialisation_mot_de_passe`
--
ALTER TABLE `reinitialisation_mot_de_passe`
    MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `Reponse_forum`
--
ALTER TABLE `Reponse_forum`
    MODIFY `id_reponse` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `Specialite`
--
ALTER TABLE `Specialite`
    MODIFY `id_specialite` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `Utilisateur`
--
ALTER TABLE `Utilisateur`
    MODIFY `id_utilisateur` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

-- --------------------------------------------------------

--
-- Structure for view `vue_evenement_places`
--
DROP TABLE IF EXISTS `vue_evenement_places`;

CREATE ALGORITHM=UNDEFINED SQL SECURITY INVOKER VIEW `vue_evenement_places`  AS SELECT `e`.`id_evenement` AS `id_evenement`, `e`.`nombre_place` AS `nombre_place`, (`e`.`date_heure_evenement` <= now()) AS `passe`, count(`i`.`ref_utilisateur`) AS `nb_inscrits`, greatest(0,(`e`.`nombre_place` - count(`i`.`ref_utilisateur`))) AS `places_restantes` FROM (`evenement` `e` left join `s_inscrire` `i` on((`i`.`ref_evenement` = `e`.`id_evenement`))) GROUP BY `e`.`id_evenement`, `e`.`nombre_place`, `e`.`date_heure_evenement` ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Candidature`
--
ALTER TABLE `Candidature`
    ADD CONSTRAINT `fk_candidature_offre` FOREIGN KEY (`ref_offre`) REFERENCES `Offre` (`id_offre`) ON DELETE CASCADE,
    ADD CONSTRAINT `fk_candidature_utilisateur` FOREIGN KEY (`ref_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Constraints for table `Demande_contact`
--
ALTER TABLE `Demande_contact`
    ADD CONSTRAINT `fk_demande_contact_utilisateur` FOREIGN KEY (`ref_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Constraints for table `Demande_etablissement`
--
ALTER TABLE `Demande_etablissement`
    ADD CONSTRAINT `fk_demande_etudiant` FOREIGN KEY (`ref_etudiant`) REFERENCES `Etudiant` (`id_etudiant`) ON DELETE CASCADE;

--
-- Constraints for table `Demande_structure`
--
ALTER TABLE `Demande_structure`
    ADD CONSTRAINT `fk_demande_utilisateur` FOREIGN KEY (`ref_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Constraints for table `Enseigner`
--
ALTER TABLE `Enseigner`
    ADD CONSTRAINT `fk_enseigner_etablissement` FOREIGN KEY (`ref_etablissement`) REFERENCES `Etablissement` (`id_etablissement`) ON DELETE CASCADE,
    ADD CONSTRAINT `fk_enseigner_medecin` FOREIGN KEY (`ref_medecin`) REFERENCES `Medecin` (`id_medecin`) ON DELETE CASCADE;

--
-- Constraints for table `Etudiant`
--
ALTER TABLE `Etudiant`
    ADD CONSTRAINT `fk_etudiant_etablissement` FOREIGN KEY (`ref_etablissement`) REFERENCES `Etablissement` (`id_etablissement`) ON DELETE RESTRICT,
    ADD CONSTRAINT `fk_etudiant_utilisateur` FOREIGN KEY (`ref_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Constraints for table `Exercer`
--
ALTER TABLE `Exercer`
    ADD CONSTRAINT `fk_exercer_hopital` FOREIGN KEY (`ref_hopital`) REFERENCES `Hopital` (`id_hopital`) ON DELETE CASCADE,
    ADD CONSTRAINT `fk_exercer_medecin` FOREIGN KEY (`ref_medecin`) REFERENCES `Medecin` (`id_medecin`) ON DELETE CASCADE;

--
-- Constraints for table `Medecin`
--
ALTER TABLE `Medecin`
    ADD CONSTRAINT `fk_medecin_utilisateur` FOREIGN KEY (`ref_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Constraints for table `Offre`
--
ALTER TABLE `Offre`
    ADD CONSTRAINT `fk_offre_entreprise` FOREIGN KEY (`ref_entreprise`) REFERENCES `Entreprise` (`id_entreprise`) ON DELETE RESTRICT,
    ADD CONSTRAINT `fk_offre_utilisateur` FOREIGN KEY (`ref_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Constraints for table `Organiser`
--
ALTER TABLE `Organiser`
    ADD CONSTRAINT `fk_organiser_evenement` FOREIGN KEY (`ref_evenement`) REFERENCES `Evenement` (`id_evenement`) ON DELETE CASCADE,
    ADD CONSTRAINT `fk_organiser_utilisateur` FOREIGN KEY (`ref_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Constraints for table `Partenaire`
--
ALTER TABLE `Partenaire`
    ADD CONSTRAINT `fk_partenaire_entreprise` FOREIGN KEY (`ref_entreprise`) REFERENCES `Entreprise` (`id_entreprise`) ON DELETE RESTRICT,
    ADD CONSTRAINT `fk_partenaire_utilisateur` FOREIGN KEY (`ref_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Constraints for table `Posseder`
--
ALTER TABLE `Posseder`
    ADD CONSTRAINT `fk_posseder_medecin` FOREIGN KEY (`ref_medecin`) REFERENCES `Medecin` (`id_medecin`) ON DELETE CASCADE,
    ADD CONSTRAINT `fk_posseder_specialite` FOREIGN KEY (`ref_specialite`) REFERENCES `Specialite` (`id_specialite`) ON DELETE CASCADE;

--
-- Constraints for table `Post_forum`
--
ALTER TABLE `Post_forum`
    ADD CONSTRAINT `fk_post_canal` FOREIGN KEY (`ref_canal`) REFERENCES `Canal_forum` (`id_canal`) ON DELETE CASCADE,
    ADD CONSTRAINT `fk_post_utilisateur` FOREIGN KEY (`ref_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Constraints for table `reinitialisation_mot_de_passe`
--
ALTER TABLE `reinitialisation_mot_de_passe`
    ADD CONSTRAINT `fk_reinit_mdp_utilisateur` FOREIGN KEY (`utilisateur_id`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `Reponse_forum`
--
ALTER TABLE `Reponse_forum`
    ADD CONSTRAINT `fk_reponse_parent` FOREIGN KEY (`ref_reponse_parent`) REFERENCES `Reponse_forum` (`id_reponse`) ON DELETE CASCADE ON UPDATE CASCADE,
    ADD CONSTRAINT `fk_reponse_post` FOREIGN KEY (`ref_post`) REFERENCES `Post_forum` (`id_post`) ON DELETE CASCADE,
    ADD CONSTRAINT `fk_reponse_utilisateur` FOREIGN KEY (`ref_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE;

--
-- Constraints for table `S_inscrire`
--
ALTER TABLE `S_inscrire`
    ADD CONSTRAINT `fk_sinscrire_evenement` FOREIGN KEY (`ref_evenement`) REFERENCES `Evenement` (`id_evenement`) ON DELETE CASCADE,
    ADD CONSTRAINT `fk_sinscrire_utilisateur` FOREIGN KEY (`ref_utilisateur`) REFERENCES `Utilisateur` (`id_utilisateur`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
