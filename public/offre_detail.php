<?php
session_start();

require_once __DIR__ . '/../src/inclues/authentification.php';
require_once __DIR__ . '/../src/repository/OffreRepository.php';
require_once __DIR__ . '/../src/repository/CandidatureRepository.php';

// Vérification que l'utilisateur est connecté
requireLogin();

// Génération du jeton CSRF s'il n'existe pas
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// Récupération et validation de l'ID de l'offre
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$offre = null;

if ($id !== false && $id !== null && $id > 0) {
    $offreRepo = new OffreRepository();
    $offre = $offreRepo->getOffreAvecEntreprise($id);
}

// Si l'offre n'existe pas, renvoyer une erreur 404
if ($offre === null) {
    http_response_code(404);
}

// Récupération des messages flash
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Vérification si l'utilisateur connecté est le propriétaire de l'offre
$estProprietaire = $offre !== null
    && ($_SESSION['role'] ?? '') === 'partenaire'
    && (int) $offre['ref_utilisateur'] === (int) $_SESSION['utilisateur_id'];

$peutVoirCandidatures = $offre !== null
    && ($_SESSION['role'] ?? '') === 'partenaire'
    && $offreRepo->getOffrePourCandidatures((int) $id, (int) $_SESSION['utilisateur_id']) !== null;

// Parcours étudiant : bouton « Postuler » et détection d'une candidature déjà envoyée
$estEtudiant = hasRole('etudiant');
$aDejaPostule = false;
if ($offre !== null && $estEtudiant) {
    try {
        $aDejaPostule = (new CandidatureRepository())->candidatureExiste(
            (int) $_SESSION['utilisateur_id'],
            (int) $offre['id_offre']
        );
    } catch (PDOException $e) {
        error_log('Erreur offre_detail (candidature) : ' . $e->getMessage());
    }
}

// Inclusion de la vue associée pour l'affichage
require __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/offres/detail.php';
        require __DIR__ . '/../views/layouts/footer.php';
