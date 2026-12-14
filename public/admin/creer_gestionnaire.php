<?php

session_start();

require_once __DIR__ . '/../../src/inclues/authentification.php';
requireRole('gestionnaire');

require_once __DIR__ . '/../../src/traitement/admin/traitementCreationGestionnaire.php';

$urlFormulaire = '/GHD/public/admin/creer_gestionnaire.php';

$_SESSION['csrf_creation_gestionnaire'] ??= bin2hex(random_bytes(32));
$csrf = $_SESSION['csrf_creation_gestionnaire'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jetonRecu = $_POST['csrf_token'] ?? null;

    if (!is_string($jetonRecu) || !hash_equals($csrf, $jetonRecu)) {
        http_response_code(403);
        exit('Requête invalide.');
    }

    try {
        creerCompteGestionnaire($_POST);

        unset($_SESSION['csrf_creation_gestionnaire']);
        $_SESSION['creation_gestionnaire_succes'] =
            'Compte créé. Le gestionnaire peut définir son mot de passe via « Mot de passe oublié ».';
    } catch (InvalidArgumentException $exception) {
        $_SESSION['creation_gestionnaire_erreur'] = $exception->getMessage();
    } catch (PDOException $exception) {
        if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
            $_SESSION['creation_gestionnaire_erreur'] = 'Cette adresse e-mail est déjà utilisée.';
        } else {
            error_log('[GHD][admin] Échec de la création d’un compte gestionnaire.');
            $_SESSION['creation_gestionnaire_erreur'] = 'Création momentanément indisponible.';
        }
    }

    header('Location: ' . $urlFormulaire, true, 303);
    exit;
}

$erreur = $_SESSION['creation_gestionnaire_erreur'] ?? null;
$succes = $_SESSION['creation_gestionnaire_succes'] ?? null;
unset($_SESSION['creation_gestionnaire_erreur'], $_SESSION['creation_gestionnaire_succes']);

$pageTitle = 'Créer un gestionnaire';
$activePage = 'admin';

require __DIR__ . '/../../views/layouts/header.php';
require __DIR__ . '/../../views/admin/utilisateurs/creerGestionnaireView.php';
require __DIR__ . '/../../views/layouts/footer.php';