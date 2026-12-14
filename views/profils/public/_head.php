<?php
$pageTitle = $titrePage ?? 'Profil';
$activePage = 'annuaire';

$breadcrumbs = [
        ['label' => 'Accueil', 'url' => '/GHD/public/index.php'],
        ['label' => 'Annuaire', 'url' => '/GHD/public/annuaire.php'],
        ['label' => 'Profil'],
];

require __DIR__ . '/../../layouts/header.php';
?>
<section class="profil-public">
