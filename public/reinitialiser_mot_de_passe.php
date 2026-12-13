<?php

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
require_once __DIR__ . '/../src/repository/UtilisateurRepository.php';

$token = trim((string) ($_GET['token'] ?? ''));

if ($token === '' || !ctype_xdigit($token)) {
    $_SESSION['reset_error'] = 'Le lien de réinitialisation est invalide.';
    header('Location: /GHD/public/mot_de_passe_oublie.php', true, 303);
    exit;
}

$repository = new UtilisateurRepository();
$tokenHash = hash('sha256', $token);
$jetonValide = $repository->trouverJetonReinitialisationValide($tokenHash);

if ($jetonValide === null) {
    $_SESSION['reset_error'] = 'Ce lien de réinitialisation est invalide, expiré ou déjà utilisé.';
    header('Location: /GHD/public/mot_de_passe_oublie.php', true, 303);
    exit;
}
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
$csrfToken = $_SESSION['csrf_token'];

$erreur = $_SESSION['new_pwd_error'] ?? null;
unset($_SESSION['new_pwd_error']);

require __DIR__ . '/../views/authentification/reinitialiser_mot_de_passe_vue.php';