<?php
$formAction = '../src/traitement/traitement_entreprise.php';
$formCsrf = $_SESSION['csrf'];
$formValeurs = ['nom_entreprise' => $nomSaisi, 'adresse' => $adresseSaisie, 'site_web' => $siteWebSaisi];
$formRetour = null;
$formPrefix = 'entreprise';
require __DIR__ . '/../views/entreprises/formulaireEntreprise.php';
?>