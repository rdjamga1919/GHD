<?php

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../repository/UtilisateurRepository.php';
require_once __DIR__ . '/../service/MailService.php';

use App\Service\MailService;

const MESSAGE_NEUTRE_DEMANDE = 'Si une adresse e-mail correspond à un compte existant, un lien de réinitialisation valable 30 minutes vient d\'être envoyé.';

/**
 * Vérifie le jeton CSRF soumis en POST.
 */
function verifierJetonCsrfLocal(?string $jeton): bool
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token']) || empty($jeton)) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $jeton);
}

/**
 * Limite le nombre de demandes successives sur une fenêtre glissante (15 min par défaut).
 */
function verifierLimiteDemandesLocal(int $maxDemandes = 5, int $fenetreSecondes = 900): bool
{
    $maintenant = time();
    $tentatives = $_SESSION['reset_rate_limit'] ?? [];

    if (!is_array($tentatives)) {
        $tentatives = [];
    }

    $valides = [];
    foreach ($tentatives as $ts) {
        if (is_int($ts) && ($maintenant - $ts) < $fenetreSecondes) {
            $valides[] = $ts;
        }
    }

    if (count($valides) >= $maxDemandes) {
        $_SESSION['reset_rate_limit'] = $valides;
        return false;
    }

    $valides[] = $maintenant;
    $_SESSION['reset_rate_limit'] = $valides;

    return true;
}

/**
 * Construit l'URL de base côté serveur (compatible avec /GHD sous Wamp/Apache).
 */
function obtenirBaseUrlLocal(): string
{
    $configuredUrl = getenv('APP_BASE_URL');
    if (is_string($configuredUrl) && trim($configuredUrl) !== '') {
        return rtrim(trim($configuredUrl), '/');
    }

    $estProduction = (getenv('APP_ENV') === 'production');
    $estHttps = $estProduction
        || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443')
        || (strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');

    $schema = $estHttps ? 'https' : 'http';
    $hote = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');

    return $schema . '://' . $hote . '/GHD';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../public/mot_de_passe_oublie.php');
    exit;
}

if (!verifierJetonCsrfLocal($_POST['csrf_token'] ?? null)) {
    $_SESSION['reset_error'] = 'Jeton de sécurité invalide. Veuillez réessayer.';
    header('Location: ../../public/mot_de_passe_oublie.php');
    exit;
}

if (!verifierLimiteDemandesLocal(5, 900)) {
    $_SESSION['reset_error'] = 'Trop de demandes effectuées. Veuillez réessayer dans quelques minutes.';
    header('Location: ../../public/mot_de_passe_oublie.php');
    exit;
}

$email = trim((string) ($_POST['email'] ?? ''));

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['reset_error'] = 'Veuillez saisir une adresse e-mail valide.';
    header('Location: ../../public/mot_de_passe_oublie.php');
    exit;
}

$repository = new UtilisateurRepository();
$utilisateur = $repository->findByEmail($email);

if ($utilisateur !== null) {
    $jetonBrut = bin2hex(random_bytes(32));
    $jetonHash = hash('sha256', $jetonBrut);
    $expiration = (new DateTimeImmutable('+30 minutes'))->format('Y-m-d H:i:s');

    if ($repository->enregistrerJetonReinitialisation($utilisateur->getIdUtilisateur(), $jetonHash, $expiration)) {
        $lien = obtenirBaseUrlLocal() . '/public/reinitialiser_mot_de_passe.php?token=' . urlencode($jetonBrut);
        $mailService = new MailService();
        $envoye = $mailService->envoyerLienReinitialisation($utilisateur->getEmail(), $lien);
        if (!$envoye) {
            error_log('[mot_de_passe_oublie_traitement] Échec de l\'envoi de l\'e-mail de réinitialisation.');
        }
    }
}

$_SESSION['reset_success'] = MESSAGE_NEUTRE_DEMANDE;
header('Location: ../../public/mot_de_passe_oublie.php');
exit;