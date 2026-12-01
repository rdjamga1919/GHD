<?php

require_once __DIR__ . '/../../inclues/authentification.php';
require_once __DIR__ . '/../../repository/SpecialiteRepository.php';

requireRole('gestionnaire');

// Consultation uniquement
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    exit('Méthode non autorisée.');
}

$specialites = [];
$erreurChargement = false;

try {
    $repository = new SpecialiteRepository();

    $specialites = $repository->findAllAvecNombreMedecins();

} catch (PDOException $e) {

    $erreurChargement = true;

    http_response_code(503);

    error_log('[GHD][ADMIN][SPECIALITES] ' . $e->getMessage());
}