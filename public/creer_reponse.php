<?php
require_once __DIR__ . '/../src/traitement/forum/outils_forum.php';
require_once __DIR__ . '/../src/repository/ReponseForumRepository.php';

exigerConnexionForum();

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/../src/traitement/forum/traitement_reponse.php';
    exit;
}

// 1. Vérifier l'identifiant de la publication (entier supérieur ou égal à 1)
$idPost = lireIdForum($_GET['id_post'] ?? null);

// 2. Vérifier que la publication existe
$reponseRepository = new ReponseForumRepository();
$publication = $idPost ? $reponseRepository->findPublication($idPost) : null;

if ($publication === null) {
    redirigerAvecMessageForum(URL_LISTE_SECTIONS, 'erreur', "Cette publication n'existe pas.");
}

// 3. Vérifier que l'utilisateur a le droit de répondre dans ce canal
if (!peutLireCanal($publication['acces'])) {
    redirigerAvecMessageForum(URL_LISTE_SECTIONS, 'erreur', "Vous n'avez pas accès à cette publication.");
}

$urlPublication = URL_DETAIL_PUBLICATION . '?id=' . (int) $idPost . '#reponses-titre';

// 4. Réponse à une réponse : la parente doit exister, être dans cette publication
//    et ne pas dépasser la profondeur maximale
$idParent = null;
$parent = null;
if (isset($_GET['id_parent'])) {
    $idParent = lireIdForum($_GET['id_parent']);
    $parent = $idParent ? $reponseRepository->findById($idParent) : null;

    if ($parent === null || (int) $parent->getRefPost() !== $idPost) {
        redirigerAvecMessageForum($urlPublication, 'erreur', "La réponse à laquelle vous répondez est introuvable.");
    }
    if ($reponseRepository->getProfondeur($idParent) >= ReponseForumRepository::PROFONDEUR_MAX) {
        redirigerAvecMessageForum(
            $urlPublication,
            'erreur',
            "Le nombre maximal de niveaux de réponses est atteint. Répondez à un niveau supérieur."
        );
    }
}

// Messages et texte déjà saisi (si le formulaire a été refusé)
$erreurs = $_SESSION['erreurs'] ?? [];
$succes  = $_SESSION['succes']  ?? [];
$valeurs = $_SESSION['valeurs'] ?? [];
unset($_SESSION['erreurs'], $_SESSION['succes'], $_SESSION['valeurs']);

$contenu = $valeurs['contenu'] ?? '';

$routes = require __DIR__ . '/../config/routes.php';
$pageTitle = 'Répondre à une publication';
$activePage = 'forum';
$bodyClass = 'forum-layout';
require __DIR__ . '/../views/layouts/header.php';
?>

<div class="container forum-page forum-reponses">

    <h1 class="page-title">
        Répondre à « <?= echapper($publication['titre']) ?> »
    </h1>

    <?php require __DIR__ . '/../views/forum/reponses/messagesViews.php'; ?>

    <?php require __DIR__ . '/../views/forum/reponses/creerReponseView.php'; ?>

    <a class="lien-retour"
       href="<?= echapper($urlPublication) ?>">
        ← Retour à la publication
    </a>
</div>

<?php require __DIR__ . '/../views/layouts/footer.php'; ?>
