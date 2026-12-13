<?php

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../repository/UtilisateurRepository.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /GHD/public/connexion.php');
    exit;
}

$jetonBrut = $_POST['token'] ?? null;

if (!is_string($jetonBrut) || strlen($jetonBrut) !== 64 || !ctype_xdigit($jetonBrut)) {
    $_SESSION['reset_error'] = 'Le lien de réinitialisation est invalide.';
    header('Location: /GHD/public/mot_de_passe_oublie.php', true, 303);
    exit;
}

$urlFormulaire = '/GHD/public/reinitialiser_mot_de_passe.php?token=' . rawurlencode($jetonBrut);

$jetonCsrf = $_POST['csrf_token'] ?? null;
$jetonSession = $_SESSION['csrf_token'] ?? null;

if (
    !is_string($jetonCsrf)
    || !is_string($jetonSession)
    || !hash_equals($jetonSession, $jetonCsrf)
) {
    $_SESSION['new_pwd_error'] = 'Jeton de sécurité invalide. Veuillez réessayer.';
    header('Location: ' . $urlFormulaire, true, 303);
    exit;
}

$motDePasse = $_POST['mot_de_passe'] ?? null;
$confirmation = $_POST['confirmation_mot_de_passe'] ?? null;

if (!is_string($motDePasse) || !is_string($confirmation)) {
    $_SESSION['new_pwd_error'] = 'Veuillez saisir et confirmer le nouveau mot de passe.';
    header('Location: ' . $urlFormulaire, true, 303);
    exit;
}

if ($motDePasse !== $confirmation) {
    $_SESSION['new_pwd_error'] = 'La confirmation ne correspond pas au mot de passe.';
    header('Location: ' . $urlFormulaire);
    exit;
}

$longueurMotDePasse = preg_match_all('/./us', $motDePasse);
if ($longueurMotDePasse === false || $longueurMotDePasse < 8) {
    $_SESSION['new_pwd_error'] = 'Le mot de passe doit contenir au moins 8 caractères.';
    header('Location: ' . $urlFormulaire);
    exit;
}
// PASSWORD_DEFAULT utilise bcrypt sur les versions PHP de MAMP utilisées ici.
if (strlen($motDePasse) > 72 || str_contains($motDePasse, "\0")) {
    $_SESSION['new_pwd_error'] = 'Le mot de passe doit contenir au maximum 72 octets et aucun caractère nul.';
    header('Location: ' . $urlFormulaire);
    exit;
}


$repository = new UtilisateurRepository();
$jetonHash = hash('sha256', $jetonBrut);
$jetonValide = $repository->trouverJetonReinitialisationValide($jetonHash);

if ($jetonValide === null) {
    $_SESSION['reset_error'] = 'Ce lien de réinitialisation est invalide, expiré ou déjà utilisé.';
    header('Location: /GHD/public/mot_de_passe_oublie.php');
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

$_SESSION = [];
session_regenerate_id(true);

$_SESSION['login_success'] = 'Votre mot de passe a été modifié. Vous pouvez vous connecter.';

header('Location: /GHD/public/connexion.php', true, 303);
exit;