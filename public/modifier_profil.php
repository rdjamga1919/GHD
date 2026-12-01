<?php
ob_start();
session_start();

require_once __DIR__ . '/../src/inclues/authentification.php';
require_once __DIR__ . '/../src/traitement/traitement_modif_identite.php';

// Vérification que l'utilisateur est connecté
requireLogin();

// Jeton CSRF commun à tous les formulaires de la page
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// Formulaire « Informations personnelles » (nom, prénom, e-mail), commun aux trois rôles.
// L'utilisateur modifié est toujours celui de la session : aucun identifiant n'est lu dans le formulaire.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'modifier_identite') {
    if (!in_array($_SESSION['role'] ?? '', ['etudiant', 'medecin', 'partenaire'], true)) {
        http_response_code(403);
        exit('Accès non autorisé.');
    }

    $_SESSION['flash'] = modifierInformationsPersonnelles((int) $_SESSION['utilisateur_id'], $_POST);
    header('Location: modifier_profil.php');
    exit;
}

// Routage en fonction du rôle de l'utilisateur
switch ($_SESSION['role']) {

    case 'medecin':
        require_once __DIR__ . '/../src/traitement/traitement_modif_medecin.php';
        require __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/profils/modification/medecinViewModif.php';
        require __DIR__ . '/../views/layouts/footer.php';
        break;

    case 'etudiant':
        require_once __DIR__ . '/../src/traitement/traitement_modif_etudiant.php';
        require __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/profils/modification/etudiantViewModif.php';
        require __DIR__ . '/../views/layouts/footer.php';
        break;

    case 'partenaire':
        require_once __DIR__ . '/../src/traitement/traitement_modif_partenaire.php';
        require __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/profils/modification/partenaireViewModif.php';
        require __DIR__ . '/../views/layouts/footer.php';
        break;

    default:
        http_response_code(403);
        echo "Accès non autorisé.";
        break;
}
