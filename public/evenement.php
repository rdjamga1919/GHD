<?php

session_start();

require_once __DIR__ . '/../src/inclues/authentification.php';
require_once __DIR__ . '/../src/inclues/evenement_droits.php';
require_once __DIR__ . '/../src/repository/EvenementRepository.php';
require_once __DIR__ . '/../src/repository/InscriptionEvenementRepository.php';

$idEvenement = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

$evenement = null;
$organisateurs = [];
$erreur = null;
$etat = null;
$estInscrit = false;
$peutVoirParticipants = false;
$peutGerer = false;

$connecte = isLoggedIn();
$roleAutorise = $connecte && in_array($_SESSION['role'] ?? '', InscriptionEvenementRepository::ROLES_AUTORISES, true);

if ($connecte && empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

if ($idEvenement !== false && $idEvenement !== null && $idEvenement > 0) {
    try {
        $repo = new EvenementRepository();
        $evenement = $repo->getEvenementDetail($idEvenement);
        if ($evenement !== null) {
            $organisateurs = $repo->getOrganisateurs($idEvenement);
            $inscriptionRepository = new InscriptionEvenementRepository();
            $etat = $inscriptionRepository->getEtat($idEvenement);
            // Boutons « Modifier » / « Supprimer » : organisateur médecin ou partenaire uniquement
            $peutGerer = peutGererEvenement($organisateurs);
            if ($connecte) {
                $idUtilisateur = (int) $_SESSION['utilisateur_id'];
                $estInscrit = $inscriptionRepository->estInscrit($idEvenement, $idUtilisateur);
                $peutVoirParticipants = isAdmin() || $repo->estOrganisateur($idEvenement, $idUtilisateur);
            }
        }
    } catch (PDOException $e) {
        error_log('evenement.php : ' . $e->getMessage());
        $erreur = "L'événement est momentanément indisponible.";
        $evenement = null;
    }
}

if ($evenement === null && $erreur === null) {
    http_response_code(404);
}

$pageTitle = $evenement !== null ? $evenement['titre'] : 'Événement introuvable';

$layouts = __DIR__ . '/../views/layouts/';
$entete = $layouts . 'header.php';
$pied = $layouts . 'footer.php';

require $entete;
require __DIR__ . '/../views/evenements/detailView.php';
require $pied;