<?php

require_once __DIR__ . '/../../inclues/authentification.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Chemins du module des sections
// URLs des sections
const URL_LISTE_SECTIONS = '/GHD/public/forum.php';
const URL_DETAIL_SECTION = '/GHD/public/section.php';
const URL_CREER_SECTION = '/GHD/public/creer_section.php';
const URL_MODIFIER_SECTION = '/GHD/public/modifier_section.php';

// URLs des publications
const URL_LISTE_PUBLICATIONS = '/GHD/public/publications.php';
const URL_DETAIL_PUBLICATION = '/GHD/public/publication.php';
const URL_CREER_PUBLICATION = '/GHD/public/creer_publication.php';
const URL_MODIFIER_PUBLICATION = '/GHD/public/modifier_publication.php';

// URLs des réponses
const URL_LISTE_REPONSES = '/GHD/public/reponses.php';
const URL_CREER_REPONSE = '/GHD/public/creer_reponse.php';
const URL_MODIFIER_REPONSE = '/GHD/public/modifier_reponse.php';
// Vérifier la connexion avec le système existant
function exigerConnexionForum(): void
{
    requireLogin();
}

// Le rôle gestionnaire correspond à l'administrateur
function estAdminForum(): bool
{
    return isAdmin();
}

function exigerAdminForum(): void
{
    exigerConnexionForum();

    if (!estAdminForum()) {
        http_response_code(403);
        exit('Accès refusé.');
    }
}

// Vérification des identifiants reçus par URL ou formulaire
function lireIdForum($valeur): ?int
{
    $id = filter_var(
        $valeur,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    return $id === false ? null : $id;
}

// Compatibilité avec le module des sections
function lireIdSection($valeur): ?int
{
    return lireIdForum($valeur);
}

// Échapper les données affichées dans les vues
// (echapper c'est convertir les caracteres speciaux
//en entités HTML avant de les afficher dans une page web.
function echapper($valeur): string
{
    return htmlspecialchars(
        (string) $valeur,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Générer un jeton CSRF
function jetonCsrfForum(): string
{
    if (empty($_SESSION['csrf_forum'])) {
        $_SESSION['csrf_forum'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_forum'];
}

// Champ caché à placer dans les formulaires
function champCsrf(): string
{
    return '<input type="hidden" name="csrf_forum" value="'
        . echapper(jetonCsrfForum())
        . '">';
}

// Vérification CSRF
function verifierCsrfForum(): bool
{
    $jeton = $_POST['csrf_forum'] ?? null;

    return $_SERVER['REQUEST_METHOD'] === 'POST'
        && is_string($jeton)
        && isset($_SESSION['csrf_forum'])
        && hash_equals($_SESSION['csrf_forum'], $jeton);
}

// Messages temporaires après redirection
function lireMessageFlashForum(): ?array
{
    $flash = $_SESSION['flash_forum'] ?? null;
    unset($_SESSION['flash_forum']);

    return is_array($flash) ? $flash : null;
}

function redirigerAvecMessageForum(
    string $url,
    string $type,
    string $message
): void {
    $_SESSION['flash_forum'] = [
        'type' => $type,
        'message' => $message
    ];

    header('Location: ' . $url, true, 303);
    exit;
}

// Libellés des deux espaces du forum (vues et création de sections)
function libellesAccesForum(): array
{
    return [
        'generale'       => 'Forum global / étudiants',
        'professionnels' => 'Forum médecins / partenaires',
    ];
}

// Autorisation de consultation selon l'accès du canal
function peutLireCanal(string $acces): bool
{
    if (!isLoggedIn()) {
        return false;
    }

    if (estAdminForum()) {
        return true;
    }

    $role = $_SESSION['role'] ?? null;

    return match ($acces) {
        'generale'       => in_array($role, ['etudiant', 'medecin', 'partenaire'], true),
        'professionnels' => in_array($role, ['medecin', 'partenaire'], true),
        default          => false,
    };
}

// Autorisation de consultation d'un objet CanalForum
function peutConsulterCanalForum(CanalForum $canal): bool
{
    return peutLireCanal($canal->getAcces());
}

// L'utilisateur connecté est-il l'auteur de la réponse ?
function estAuteurReponse(ReponseForum $reponse): bool
{
    return isLoggedIn()
        && (int) $reponse->getRefUtilisateur()
        === (int) $_SESSION['utilisateur_id'];
}

// Modifier : seulement l'auteur
function peutModifierReponse(ReponseForum $reponse): bool
{
    return estAuteurReponse($reponse);
}

// Supprimer : l'auteur ou le gestionnaire (modération)
function peutSupprimerReponse(ReponseForum $reponse): bool
{
    return isLoggedIn()
        && (estAuteurReponse($reponse) || estAdminForum());
}