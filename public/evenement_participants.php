<?php
session_start();

require_once __DIR__ . '/../src/inclues/authentification.php';
require_once __DIR__ . '/../src/repository/EvenementRepository.php';
require_once __DIR__ . '/../src/repository/InscriptionEvenementRepository.php';

requireLogin();

$idEvenement = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if ($idEvenement === false || $idEvenement === null || $idEvenement <= 0) {
    http_response_code(404);
    exit('Événement introuvable.');
}

$evenement = null;
$participants = [];
$erreur = null;

try {
    $repo = new EvenementRepository();
    $evenement = $repo->getEvenementDetail($idEvenement);

    if ($evenement === null) {
        http_response_code(404);
        exit('Événement introuvable.');
    }

    // Droits vérifiés côté serveur : organisateur de cet événement ou gestionnaire.
    if (!isAdmin() && !$repo->estOrganisateur($idEvenement, (int)$_SESSION['utilisateur_id'])) {
        http_response_code(403);
        exit('Accès refusé.');
    }

    $participants = (new InscriptionEvenementRepository())->getParticipants($idEvenement);
} catch (PDOException $e) {
    error_log('evenement_participants.php : ' . $e->getMessage());
    $erreur = 'La liste des participants est momentanément indisponible.';
}

$pageTitle = 'Participants' . ($evenement !== null ? ' – ' . $evenement['titre'] : '');

$layouts = __DIR__ . '/../views/layouts/';
require $layouts . 'header.php';
require __DIR__ . '/../views/evenements/participantsView.php';
require $layouts . 'footer.php';