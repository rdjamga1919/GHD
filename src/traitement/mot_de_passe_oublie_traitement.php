<?php

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../repository/UtilisateurRepository.php';
require_once __DIR__ . '/../service/MailService.php';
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
    // 1. Clé 'base_url' de src/config/Mail.php (config locale, non versionnée)
    $fichier = __DIR__ . '/../config/Mail.php';
    if (is_file($fichier)) {
        $config = require $fichier;
        if (is_array($config) && !empty($config['base_url']) && is_string($config['base_url'])) {
            return rtrim(trim($config['base_url']), '/');
        }
    }

    // 2. Variable d'environnement APP_BASE_URL
    $urlConfiguree = getenv('APP_BASE_URL');
    if (is_string($urlConfiguree) && trim($urlConfiguree) !== '') {
        return rtrim(trim($urlConfiguree), '/');
    }

    // 3. Valeur par défaut : Wamp (port 80). On n'utilise volontairement pas
    //    l'en-tête Host de la requête (risque d'empoisonnement du lien).
    return 'http://localhost/GHD';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../public/mot_de_passe_oublie.php');
    exit;
}
$jetonCsrf = $_POST['csrf_token'] ?? null;

if (!is_string($jetonCsrf) || !verifierJetonCsrfLocal($jetonCsrf)) {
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

    if ($repository->enregistrerJetonReinitialisation($utilisateur->getIdUtilisateur(), $jetonHash)) {        $lien = obtenirBaseUrlLocal() . '/public/reinitialiser_mot_de_passe.php?token=' . urlencode($jetonBrut);
        $lienHtml = htmlspecialchars($lien, ENT_QUOTES, 'UTF-8');
        $prenomHtml = htmlspecialchars(
            $utilisateur->getPrenom(),
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );

        $message = '<p>Bonjour ' . $prenomHtml . ',</p>'
            . '<p>Nous avons reçu une demande de réinitialisation du mot de passe '
            . 'de votre compte GHD-HSP.</p>'
            . '<p><a href="' . $lienHtml . '">Réinitialiser mon mot de passe</a></p>'
            . '<p>Ce lien est valable 30 minutes.</p>'
            . '<p>Si vous n’êtes pas à l’origine de cette demande, ignorez cet e-mail. '
            . 'Votre mot de passe restera inchangé.</p>'
            . '<p>L’équipe GHD-HSP</p>';

        try {
            $mailService = new MailService();
            $envoye = $mailService->envoyer(
                $utilisateur->getEmail(),
                'Réinitialisation de votre mot de passe GHD',
                $message
            );
        } catch (Throwable $e) {
            // Mail.php absent, Composer non installé... : détail dans le journal uniquement
            error_log('[mot_de_passe_oublie_traitement] ' . $e->getMessage());
            $envoye = false;
        }
        if (!$envoye) {
            error_log('[mot_de_passe_oublie_traitement] Échec de l\'envoi de l\'e-mail de réinitialisation.');
        }
    }
}

$_SESSION['reset_success'] = MESSAGE_NEUTRE_DEMANDE;
header('Location: ../../public/mot_de_passe_oublie.php');
exit;