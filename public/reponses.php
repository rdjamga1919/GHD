<?php
require_once __DIR__ . '/../src/traitement/forum/outils_forum.php';
require_once __DIR__ . '/../src/repository/ReponseForumRepository.php';

exigerConnexionForum();

// Traitement de la suppression d'une réponse
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/../src/traitement/forum/traitement_reponse.php';
    exit;
}

// 1. Vérifier l'identifiant de la publication (entier supérieur ou égal à 1)
$idPost = lireIdForum($_GET['id_post'] ?? null);

// 2. Vérifier que la publication existe
$reponseRepository = new ReponseForumRepository();
$publication = $idPost
        ? $reponseRepository->findPublication($idPost)
        : null;

if ($publication === null) {
    $_SESSION['erreurs'] = ["Cette publication n'existe pas."];
    header('Location: ' . URL_LISTE_SECTIONS);
    exit;
}

// 3. Vérifier que l'utilisateur a le droit de lire ce canal
if (!peutLireCanal($publication['acces'])) {
    $_SESSION['erreurs'] = ["Vous n'avez pas accès à cette publication."];
    header('Location: ' . URL_LISTE_SECTIONS);
    exit;
}

// 4. Récupérer les réponses (déjà triées de la plus ancienne à la plus récente)
$reponses = $reponseRepository->findByPublication($idPost);

$erreurs = $_SESSION['erreurs'] ?? [];
$succes  = $_SESSION['succes']  ?? [];
unset($_SESSION['erreurs'], $_SESSION['succes']);

$routes = require __DIR__ . '/../config/routes.php';
$pageTitle = 'Réponses';
$activePage = 'forum';

require __DIR__ . '/../views/layouts/header.php';
?>

<div class="forum-reponses">

    <h1>Réponses à « <?= echapper($publication['titre']) ?> »</h1>

    <?php require __DIR__ . '/../views/forum/reponses/messagesViews.php'; ?>

    <div class="barre-haut">
        <a class="btn"
           href="<?= URL_CREER_REPONSE ?>?id_post=<?= (int) $idPost ?>">
            Répondre
        </a>
    </div>

    <?php require __DIR__ . '/../views/forum/reponses/listeReponsesView.php'; ?>

    <a class="lien-retour" href="<?= URL_LISTE_SECTIONS ?>">
        ← Retour au forum
    </a>

</div>

<?php require __DIR__ . '/../views/layouts/footer.php'; ?>
