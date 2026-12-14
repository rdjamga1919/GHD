<?php
$formAction = '../src/traitement/traitement_etablissement.php';
$formCsrf = $_SESSION['csrf'];
$formValeurs = $ancien;
$formRetour = null;
$formPrefix = 'etablissement';
require __DIR__ . '/../views/etablissements/formulaireEtablissement.php';
?>