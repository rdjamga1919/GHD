<?php

declare(strict_types=1);

require_once __DIR__ . '/securite_reset.php';
require_once __DIR__ . '/../repository/UtilisateurRepository.php';
require_once __DIR__ . '/../service/MailService.php';

use App\Service\MailService;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /public/connexion.php');
    exit;
}

$jetonBrut = trim((string) ($_POST['token'] ?? ''));
$motDePasse = (string) ($_POST['mot_de_passe'] ?? '');
$confirmation = (string) ($_POST['confirmation_mot_de_passe'] ?? '');
$urlFormulaire = '/public/reinitialiser_mot_de_passe.php?token=' . urlencode($jetonBrut);

if (!verifierJetonCsrf($_POST['csrf_token'] ?? null)) {
    $_SESSION['new_pwd_error'] = 'Jeton de sécurité invalide. Veuillez réessayer.';
    header('Location: ' . $urlFormulaire);
    exit;
}

if ($jetonBrut === '' || !ctype_xdigit($jetonBrut)) {
    $_SESSION['reset_error'] = 'Le lien de réinitialisation est invalide.';
    header('Location: /public/mot_de_passe_oublie.php');
    exit;
}

if ($motDePasse !== $confirmation) {
    $_SESSION['new_pwd_error'] = 'La confirmation ne correspond pas au mot de passe.';
    header('Location: ' . $urlFormulaire);
    exit;
}

$erreurRegle = validerReglesMotDePasse($motDePasse);
if ($erreurRegle !== null) {
    $_SESSION['new_pwd_error'] = $erreurRegle;
    header('Location: ' . $urlFormulaire);
    exit;
}

$repository = new UtilisateurRepository();
$jetonHash = hash('sha256', $jetonBrut);
$jetonValide = $repository->trouverJetonReinitialisationValide($jetonHash);

if ($jetonValide === null) {
    $_SESSION['reset_error'] = 'Ce lien de réinitialisation est invalide, expiré ou déjà utilisé.';
    header('Location: /public/mot_de_passe_oublie.php');
    exit;
}

$nouveauHash = password_hash($motDePasse, PASSWORD_DEFAULT);
$idUtilisateur = (int) $jetonValide['utilisateur_id'];
$idJeton = (int) $jetonValide['id'];

if (!$repository->reinitialiserMotDePasseAvecJeton($idUtilisateur, $idJeton, $nouveauHash)) {
    $_SESSION['new_pwd_error'] = 'Une erreur technique est survenue lors de la mise à jour.';
    header('Location: ' . $urlFormulaire);
    exit;
}

$mailService = new MailService('no-reply@ghd.local', getenv('APP_ENV') !== 'production');
$mailService->envoyerConfirmationChangementMotDePasse((string) $jetonValide['email']);

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        (bool) $params['secure'],
        (bool) $params['httponly']
    );
}
session_regenerate_id(true);
$_SESSION['login_success'] = 'Votre mot de passe a été modifié. Vous pouvez vous connecter.';

header('Location: /public/connexion.php');
exit;