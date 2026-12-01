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

// Accès rapides
$routes = require __DIR__ . '/../../../config/routes.php';

$accesRapides = [];

if (!empty($routes['admin_utilisateurs'])) {

    $accesRapides[] = [
        'url' => $routes['admin_utilisateurs'],
        'libelle' => 'Gérer les utilisateurs'
    ];
}