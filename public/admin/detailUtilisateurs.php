<?php
ob_start();
//page : public/admin/detailUtilisateurs
session_start();
require_once __DIR__ . '/../../src/inclues/authentification.php';

// Le helper commun conserve une URL de connexion hors du sous-dossier MAMP.
if (!isLoggedIn()) {
    header('Location: /GHD/public/connexion.php');
    exit;
}
requireRole('gestionnaire');

require_once __DIR__ . '/../../src/traitement/admin/traitementDetailUtilisateur.php';

require __DIR__ . '/../../views/layouts/header.php';
require __DIR__ . '/../../views/admin/utilisateurs/detailUtilisateurView.php';
require __DIR__ . '/../../views/layouts/footer.php';