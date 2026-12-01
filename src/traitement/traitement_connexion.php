<?php

session_start();

require_once __DIR__ . '/../repository/UtilisateurRepository.php';

function echec(string $message): void
{
    $_SESSION['erreur_connexion'] = $message;

    header('Location: /GHD/public/connexion.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /GHD/public/connexion.php');
    exit;
}

$email = $_POST['email'] ?? '';
$motDePasse = $_POST['mot_de_passe'] ?? '';

if (!is_string($email) || !is_string($motDePasse)) {
    echec('Email ou mot de passe incorrect.');
}

$email = trim($email);

if ($email === '' || $motDePasse === '') {
    echec('Veuillez remplir tous les champs.');
}

try {

    $repository = new UtilisateurRepository();

    $utilisateur = $repository->findByEmail($email);

} catch (PDOException $exception) {

    error_log('[GHD][connexion] Erreur BDD.');

    echec('Connexion momentanément indisponible.');
}

// Vérifier les identifiants

if (
    $utilisateur === null
    || !password_verify(
        $motDePasse,
        $utilisateur->getMotDePasse()
    )
) {
    echec('Email ou mot de passe incorrect.');
}

// Vérifier le statut

if ($utilisateur->estEnAttente()) {
    echec("Votre compte n'a pas encore été validé.");
}

if ($utilisateur->estBloque()) {
    echec("Votre compte a été suspendu par un gestionnaire.");
}

if (!$utilisateur->estActif()) {
    echec('Votre compte ne permet pas la connexion.');
}

// Création de la session

session_regenerate_id(true);

$_SESSION['utilisateur_id'] =
    $utilisateur->getIdUtilisateur();

$_SESSION['role'] =
    $utilisateur->getRole();

// Redirection

$destination = $utilisateur->getRole() === 'gestionnaire'
    ? '/GHD/public/admin/GestionUtilisateurs.php'
    : '/GHD/public/profil.php';

header('Location: ' . $destination, true, 303);
exit;