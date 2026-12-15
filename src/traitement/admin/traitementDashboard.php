<?php


require_once __DIR__ . '/../../inclues/authentification.php';
require_once __DIR__ . '/../../repository/AdminDashboardRepository.php';
require_once __DIR__ . '/../../repository/HopitalRepository.php';
require_once __DIR__ . '/../../repository/SpecialiteRepository.php';

requireRole('gestionnaire');

// Consultation uniquement
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    exit('Méthode non autorisée.');
}

// Initialisation des données
$statistiques = null;
$hopitaux = [];
$specialites = [];

$erreurStatistiques = null;
$erreurHopitaux = false;
$erreurSpecialites = false;

// Récupération des statistiques
try {

    $repository = new AdminDashboardRepository();

    $statistiques = $repository->getStatistiques();

} catch (PDOException $e) {

    $erreurStatistiques =
        'Les statistiques sont momentanément indisponibles.';

    error_log('[GHD][ADMIN][DASHBOARD] ' . $e->getMessage());
}

// Récupération des hôpitaux
try {

    $repository = new HopitalRepository();

    $hopitaux = $repository->findAllAvecNombreMedecins();

} catch (PDOException $e) {

    $erreurHopitaux = true;

    error_log('[GHD][ADMIN][HOPITAUX] ' . $e->getMessage());
}

// Récupération des spécialités
try {

    $repository = new SpecialiteRepository();

    $specialites = $repository->findAllAvecNombreMedecins();

} catch (PDOException $e) {

    $erreurSpecialites = true;

    error_log('[GHD][ADMIN][SPECIALITES] ' . $e->getMessage());
}

// Jeton CSRF des formulaires de création
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// Messages renvoyés par les traitements de création (affichés une seule fois)
$erreursEntreprise = (array) ($_SESSION['erreurs'] ?? []);
$succesEntreprise = (array) ($_SESSION['succes'] ?? []);
$valeursEntreprise = (array) ($_SESSION['valeurs'] ?? []);
$entrepriseExistante = $_SESSION['entreprise_existante'] ?? null;

$erreursEtablissement = (array) ($_SESSION['erreurs_etablissement'] ?? []);
$succesEtablissement = (string) ($_SESSION['succes_etablissement'] ?? '');
$ancienEtablissement = (array) ($_SESSION['ancien_etablissement'] ?? []);

unset(
    $_SESSION['erreurs'],
    $_SESSION['succes'],
    $_SESSION['valeurs'],
    $_SESSION['entreprise_existante'],
    $_SESSION['erreurs_etablissement'],
    $_SESSION['succes_etablissement'],
    $_SESSION['ancien_etablissement']
);

// Les formulaires restent repliés, sauf après une erreur
$ouvrirEntreprise = $erreursEntreprise !== [] || $valeursEntreprise !== [];
$ouvrirEtablissement = $erreursEtablissement !== [] || $ancienEtablissement !== [];

// Accès rapides
$routes = require __DIR__ . '/../../../config/routes.php';

$accesRapides = [];

if (!empty($routes['admin_utilisateurs'])) {

    $accesRapides[] = [
        'url' => $routes['admin_utilisateurs'],
        'libelle' => 'Gérer les utilisateurs'
    ];
}
