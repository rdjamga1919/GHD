<?php
// src/traitement/admin/traitementDetailUtilisateur.php
// Charge les données de la fiche admin d'un utilisateur (lecture seule).
// Inclus par public/admin/detailUtilisateurs.php : la session est démarrée et
// requireRole('gestionnaire') a déjà été appelé.
//
// Variables fournies à la vue : $utilisateur, $partenaire, $entreprise,
// $erreurChargement, $libellesRole.

require_once __DIR__ . '/../../repository/UtilisateurRepository.php';
require_once __DIR__ . '/../../repository/PartenaireRepository.php';
require_once __DIR__ . '/../../repository/EntrepriseRepository.php';

$utilisateur = null;
$partenaire = null;
$entreprise = null;
$erreurChargement = false;

$libellesRole = [
    'etudiant'     => 'Étudiant',
    'medecin'      => 'Médecin',
    'partenaire'   => 'Partenaire',
    'gestionnaire' => 'Gestionnaire',
];

// ID du compte consulté
$idUtilisateur = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($idUtilisateur === false || $idUtilisateur === null) {
    http_response_code(400);
} else {
    try {
        $utilisateur = (new UtilisateurRepository())->findById($idUtilisateur);

        if ($utilisateur === null) {
            http_response_code(404);
        } elseif ($utilisateur->getRole() === 'partenaire') {
            // Partenaire, puis son entreprise via getRefEntreprise()
            $partenaire = (new PartenaireRepository())->findById($idUtilisateur);

            if ($partenaire !== null && $partenaire->getRefEntreprise() > 0) {
                $entreprise = (new EntrepriseRepository())->getEntreprise($partenaire->getRefEntreprise());
            }
        }
    } catch (PDOException $exception) {
        $erreurChargement = true;
        http_response_code(503);
        error_log('[GDH][detail-utilisateur] Echec du chargement de la fiche.');
    }
}