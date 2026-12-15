<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__
    . '/../../src/inclues/authentification.php';

requireRole('gestionnaire');

require_once __DIR__
    . '/../../src/traitement/admin/traitementDashboard.php';

$pageTitle = 'Tableau de bord';

$activePage = 'admin';

$breadcrumbs = [
    [
        'label' => 'Accueil',
        'url' => '/GHD/public/index.php'
    ],
    [
        'label' => 'Administration',
        'url' => null
    ],
    [
        'label' => 'Tableau de bord',
        'url' => null
    ],
];

require __DIR__ . '/../../views/layouts/header.php';

require __DIR__ . '/../../views/admin/dashboardView.php';

require __DIR__ . '/../../views/layouts/footer.php';