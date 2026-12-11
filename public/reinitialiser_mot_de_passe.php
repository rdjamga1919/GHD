<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/traitement/securite_reset.php';
require_once __DIR__ . '/../src/repository/UtilisateurRepository.php';

$token = trim((string) ($_GET['token'] ?? ''));

if ($token === '' || !ctype_xdigit($token)) {
    $_SESSION['reset_error'] = 'Le lien de réinitialisation est invalide.';
    header('Location: /public/mot_de_passe_oublie.php');
    exit;
}

$repository = new UtilisateurRepository();
$tokenHash = hash('sha256', $token);
$jetonValide = $repository->trouverJetonReinitialisationValide($tokenHash);

if ($jetonValide === null) {
    $_SESSION['reset_error'] = 'Ce lien de réinitialisation est invalide, expiré ou déjà utilisé.';
    header('Location: /public/mot_de_passe_oublie.php');
    exit;
}

require_once __DIR__ . '/../views/authentification/reinitialiser_mot_de_passe_vue.php';