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
    $_SESSION['erreurs'] = ["Cette publication n'existe pas."];
    header('Location: ' . URL_LISTE_SECTIONS);
    exit;
}

// 3. Vérifier que l'utilisateur a le droit de répondre dans ce canal
if (!peutLireCanal($publication['acces'])) {
    $_SESSION['erreurs'] = ["Vous n'avez pas accès à cette publication."];
    header('Location: ' . URL_LISTE_SECTIONS);
    exit;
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
       href="<?= echapper(URL_DETAIL_PUBLICATION . '?id=' . (int) $idPost . '#reponses-titre') ?>">
        ← Retour à la publication
    </a>
</div>

<?php require __DIR__ . '/../views/layouts/footer.php'; ?>
