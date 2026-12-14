<?php
ob_start();
//page : public/admin/dashboard
session_start();
require_once __DIR__ . '/../../src/inclues/authentification.php';

// Le helper commun conserve une URL de connexion hors du sous-dossier MAMP.
if (!isLoggedIn()) {
    header('Location: /GHD/public/connexion.php');
    exit;
}
requireRole('gestionnaire');

require_once __DIR__ . '/../../src/repository/AdminDashboardRepository.php';
require_once __DIR__ . '/../../src/repository/UtilisateurRepository.php';

$stats = [];
$utilisateurs = [];
$erreurChargement = false;

try {
    $stats = (new AdminDashboardRepository())->getStatistiques();
    $utilisateurs = array_values(array_filter(
        (new UtilisateurRepository())->findAll(),
        static fn(Utilisateur $utilisateur): bool => $utilisateur->estValide()
    ));
} catch (PDOException $exception) {
    $erreurChargement = true;
    http_response_code(503);
    error_log('[GDH][dashboard] Echec du chargement du tableau de bord.');
}

// Jeton CSRF partagé avec les traitements entreprise et établissement
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf'];

// Retour des traitements entreprise / établissement (messages lus puis effacés)
$succesDashboard = $_SESSION['succes'] ?? [];
if (!empty($_SESSION['succes_etablissement'])) {
    $succesDashboard[] = $_SESSION['succes_etablissement'];
}
$erreursDashboard = array_merge(
    $_SESSION['erreurs'] ?? [],
    $_SESSION['erreurs_etablissement'] ?? []
);
$entrepriseExistante = $_SESSION['entreprise_existante'] ?? null;
$valeursEntreprise = $_SESSION['valeurs'] ?? [];
$valeursEtablissement = $_SESSION['ancien_etablissement'] ?? [];

unset(
    $_SESSION['succes'],
    $_SESSION['succes_etablissement'],
    $_SESSION['erreurs'],
    $_SESSION['erreurs_etablissement'],
    $_SESSION['entreprise_existante'],
    $_SESSION['valeurs'],
    $_SESSION['ancien_etablissement']
);

// Les formulaires restent repliés, sauf s'il faut corriger une saisie
$ouvrirEntreprise = !empty($valeursEntreprise);
$ouvrirEtablissement = !empty($valeursEtablissement);

$libellesRole = [
    'etudiant'     => 'Étudiant',
    'medecin'      => 'Médecin',
    'partenaire'   => 'Partenaire',
    'gestionnaire' => 'Gestionnaire',
];

require __DIR__ . '/../../views/layouts/header.php';
require __DIR__ . '/../../views/admin/dashboardView.php';
require __DIR__ . '/../../views/layouts/footer.php';