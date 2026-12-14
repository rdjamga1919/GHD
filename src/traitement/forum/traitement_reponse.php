<?php
/*
 * Traitement des réponses du forum.
 * Le champ caché "action" du formulaire indique quoi faire : creer ou supprimer.
 *
 * Messages : les erreurs de saisie reviennent sur le formulaire (via $_SESSION['erreurs']),
 * tout le reste passe par redirigerAvecMessageForum() (message "flash" affiché par la page d'arrivée).
 */

require_once __DIR__ . '/outils_forum.php';
require_once __DIR__ . '/../../repository/ReponseForumRepository.php';


/* ------------------------------------------------------------------
   Petites fonctions utiles
   ------------------------------------------------------------------ */

// Redirige vers une page, puis arrête le script
function allerAForum(string $url): void
{
    header('Location: ' . $url, true, 303);
    exit;
}

// Redirige avec un message d'erreur affiché sur la page d'arrivée
function echecForum(string $url, string $message): void
{
    redirigerAvecMessageForum($url, 'erreur', $message);
}

function urlListeForum(): string
{
    return URL_LISTE_SECTIONS;
}

function urlPublicationForum(int $idPost): string
{
    return URL_DETAIL_PUBLICATION . '?id=' . $idPost . '#reponses-titre';
}

// Lit un champ texte du formulaire (sans espaces au début et à la fin)
function lireTexteForum(string $nom): string
{
    if (!isset($_POST[$nom]) || !is_string($_POST[$nom])) {
        return '';
    }
    return str_replace("\r\n", "\n", trim($_POST[$nom]));
}

// Lit un identifiant du formulaire : un entier >= 1, sinon null
function lireIdFormulaireForum(string $nom): ?int
{
    return lireIdForum($_POST[$nom] ?? null);
}

// Vérifie le contenu d'une réponse et retourne la liste des erreurs
function verifierContenuReponse(string $contenu): array
{
    $erreurs = [];

    if ($contenu === '') {
        $erreurs[] = "Le contenu de la réponse est obligatoire.";
    } elseif (mb_strlen($contenu) > 2000) {
        $erreurs[] = "La réponse ne doit pas dépasser 2000 caractères.";
    }

    return $erreurs;
}


/* ------------------------------------------------------------------
   Les 3 actions
   ------------------------------------------------------------------ */

function traiterCreationReponse(ReponseForumRepository $reponseRepository): void
{
    $idPost  = lireIdFormulaireForum('id_post');
    $contenu = lireTexteForum('contenu');

    // 1. La publication doit exister
    $publication = $idPost ? $reponseRepository->findPublication($idPost) : null;
    if ($publication === null) {
        echecForum(urlListeForum(), "Cette publication n'existe pas.");
    }

    // 2. L'utilisateur doit avoir accès au canal de la publication
    if (!peutLireCanal($publication['acces'])) {
        echecForum(urlListeForum(), "Vous n'avez pas accès à cette publication.");
    }

    // 3. Réponse à une réponse : la réponse parente doit exister, appartenir
    //    à la MÊME publication et ne pas dépasser la profondeur maximale.
    $idParent = null;
    if (isset($_POST['id_parent']) && $_POST['id_parent'] !== '') {
        $idParent = lireIdFormulaireForum('id_parent');
        $parent = $idParent ? $reponseRepository->findById($idParent) : null;

        if ($parent === null || (int) $parent->getRefPost() !== $idPost) {
            echecForum(urlPublicationForum($idPost), "La réponse à laquelle vous répondez est introuvable.");
        }
        if ($reponseRepository->getProfondeur($idParent) >= ReponseForumRepository::PROFONDEUR_MAX) {
            echecForum(
                urlPublicationForum($idPost),
                "Le nombre maximal de niveaux de réponses est atteint. Répondez à un niveau supérieur."
            );
        }
    }

    $urlFormulaire = URL_CREER_REPONSE . '?id_post=' . $idPost
        . ($idParent !== null ? '&id_parent=' . $idParent : '');

    // 4. Le contenu ne doit pas être vide
    $erreurs = verifierContenuReponse($contenu);

    if (!empty($erreurs)) {
        $_SESSION['erreurs'] = $erreurs;
        $_SESSION['valeurs'] = ['contenu' => $contenu];
        allerAForum($urlFormulaire);
    }

    // 5. Enregistrement (l'auteur vient de la SESSION, jamais du formulaire)
    $reponse = new ReponseForum(null, $idPost, $contenu, null, (int) $_SESSION['utilisateur_id']);
    $reponse->setRefReponseParent($idParent);

    try {
        $reponseRepository->insert($reponse);
    } catch (PDOException $e) {
        error_log("Erreur création réponse : " . $e->getMessage());
        $_SESSION['erreurs'] = ["Une erreur est survenue lors de l'enregistrement. Veuillez réessayer."];
        $_SESSION['valeurs'] = ['contenu' => $contenu];
        allerAForum($urlFormulaire);
    }

    redirigerAvecMessageForum(
        urlPublicationForum($idPost),
        'succes',
        'Votre réponse a bien été publiée.'
    );
}

function traiterSuppressionReponse(ReponseForumRepository $reponseRepository): void
{
    $idReponse = lireIdFormulaireForum('id_reponse');

    // 1. La réponse doit exister
    $reponse = $idReponse ? $reponseRepository->findById($idReponse) : null;
    if ($reponse === null) {
        echecForum(urlListeForum(), "Cette réponse n'existe pas.");
    }

    $urlPublication = urlPublicationForum((int) $reponse->getRefPost());

    // 2. L'utilisateur doit avoir accès au canal
    $publication = $reponseRepository->findPublication(
        (int) $reponse->getRefPost()
    );

    if ($publication === null || !peutLireCanal($publication['acces'])) {
        echecForum(urlListeForum(), "Vous n'avez pas accès à cette publication.");
    }

    // 3. Seul l'auteur peut supprimer
    if (!peutSupprimerReponse($reponse)) {
        echecForum($urlPublication, "Vous ne pouvez supprimer que vos propres réponses.");
    }

    // 4. Suppression (refusée si d'autres réponses sont rattachées à celle-ci)
    try {
        $reponseRepository->supprimerSansEnfants($idReponse);
    } catch (DomainException $e) {
        echecForum($urlPublication, $e->getMessage());
    } catch (PDOException $e) {
        error_log("Erreur suppression réponse : " . $e->getMessage());
        echecForum($urlPublication, "Une erreur est survenue lors de la suppression. Veuillez réessayer.");
    }

    redirigerAvecMessageForum($urlPublication, 'succes', 'La réponse a été supprimée.');
}


/* ------------------------------------------------------------------
   Programme principal
   ------------------------------------------------------------------ */

// Il faut être connecté
exigerConnexionForum();

// On accepte uniquement les formulaires envoyés en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    allerAForum(urlListeForum());
}

// Protection CSRF : le jeton du formulaire doit être le bon
if (!verifierCsrfForum()) {
    echecForum(urlListeForum(), "Formulaire invalide ou expiré. Veuillez réessayer.");
}

$reponseRepository = new ReponseForumRepository();
$action = $_POST['action'] ?? '';

if ($action === 'creer') {
    traiterCreationReponse($reponseRepository);
} elseif ($action === 'supprimer') {
    traiterSuppressionReponse($reponseRepository);
}

// Si on arrive ici, l'action est inconnue
echecForum(urlListeForum(), "Action non reconnue.");
