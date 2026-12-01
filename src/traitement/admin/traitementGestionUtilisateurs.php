<?php

require_once __DIR__ . '/../../inclues/authentification.php';
require_once __DIR__ . '/../../repository/UtilisateurRepository.php';

requireRole('gestionnaire');

$utilisateurs = [];
$erreurChargement = false;

$libellesRole = [
    'etudiant' => 'Étudiant',
    'medecin' => 'Médecin',
    'partenaire' => 'Partenaire',
    'gestionnaire' => 'Gestionnaire'
];

$libellesStatut = [
    'actif' => 'Actif',
    'en_attente' => 'En attente',
    'bloque' => 'Bloqué'
];

// Génération du jeton CSRF
if (empty($_SESSION['csrf_gestion_utilisateurs'])) {
    $_SESSION['csrf_gestion_utilisateurs'] =
        bin2hex(random_bytes(32));
}

$csrf = $_SESSION['csrf_gestion_utilisateurs'];

// Redirection avec un message
function retourGestionUtilisateurs(
    string $message,
    string $type
): void
{
    $_SESSION['message'] = $message;
    $_SESSION['messageType'] = $type;

    header('Location: GestionUtilisateurs.php', true, 303);
    exit;
}

// ==========================================
// POST : Gestion des comptes
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Vérification CSRF
    $csrfToken = $_POST['csrf_token'] ?? '';

    if (!is_string($csrfToken)
        || !hash_equals($csrf, $csrfToken)) {

        http_response_code(403);
        exit('Requête invalide.');
    }

    // Récupération de l'action et de l'identifiant
    $action = $_POST['action'] ?? '';

    $idUtilisateur = filter_var(
        $_POST['id_utilisateur'] ?? '',
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($idUtilisateur === false) {
        retourGestionUtilisateurs(
            'Identifiant invalide.',
            'error'
        );
    }

    // Vérifier que l'action est autorisée
    if (!in_array(
        $action,
        ['valider', 'refuser', 'bloquer', 'debloquer'],
        true
    )) {
        retourGestionUtilisateurs(
            'Action non autorisée.',
            'error'
        );
    }

    try {

        $repository = new UtilisateurRepository();

        $utilisateur = $repository->findById($idUtilisateur);

        // Vérifier que le compte existe
        if ($utilisateur === null) {
            retourGestionUtilisateurs(
                'Utilisateur introuvable.',
                'error'
            );
        }

        // Protéger les gestionnaires
        if ($utilisateur->getRole() === 'gestionnaire') {
            retourGestionUtilisateurs(
                'Action interdite sur un gestionnaire.',
                'error'
            );
        }

        $nomComplet = $utilisateur->getPrenom()
            . ' '
            . $utilisateur->getNom();

        // Exécuter l'action
        switch ($action) {

            case 'valider':

                $resultat = $repository
                    ->validerInscription($idUtilisateur);

                $message = "Le compte de $nomComplet a été validé.";

                break;

            case 'refuser':

                $resultat = $repository
                    ->refuserInscription($idUtilisateur);

                $message = "L'inscription de $nomComplet a été refusée et supprimée.";

                break;

            case 'bloquer':

                $resultat = $repository
                    ->bloquerUtilisateur($idUtilisateur);

                $message = "Le compte de $nomComplet a été bloqué.";

                break;

            case 'debloquer':

                $resultat = $repository
                    ->debloquerUtilisateur($idUtilisateur);

                $message = "Le compte de $nomComplet a été débloqué.";

                break;
        }

        if ($resultat) {
            retourGestionUtilisateurs($message, 'success');
        }

        retourGestionUtilisateurs(
            'Action impossible pour le statut actuel du compte.',
            'error'
        );

    } catch (PDOException $exception) {

        error_log('[GHD][ADMIN] Erreur de gestion du compte.');

        retourGestionUtilisateurs(
            'Une erreur est survenue.',
            'error'
        );
    }
}

// ==========================================
// GET : Recherche et filtres
// ==========================================

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET, POST');
    exit('Méthode non autorisée.');
}

$recherche = $_GET['recherche'] ?? '';
$role = $_GET['role'] ?? '';
$statut = $_GET['statut'] ?? '';

$recherche = is_string($recherche)
    ? trim($recherche)
    : '';

$role = is_string($role) ? $role : '';
$statut = is_string($statut) ? $statut : '';

// Vérification du rôle
if (!array_key_exists($role, $libellesRole)) {
    $role = '';
}

// Vérification du statut
if (!array_key_exists($statut, $libellesStatut)) {
    $statut = '';
}

// Récupération des utilisateurs
try {

    $repository = new UtilisateurRepository();

    $utilisateurs = $repository->rechercherUtilisateurs(
        $recherche,
        $role,
        $statut
    );

} catch (PDOException $exception) {

    $erreurChargement = true;

    http_response_code(503);

    error_log('[GHD][ADMIN] Erreur de chargement.');
}

// Récupération des messages
$message = $_SESSION['message'] ?? '';
$messageType = $_SESSION['messageType'] ?? '';

unset(
    $_SESSION['message'],
    $_SESSION['messageType']
);