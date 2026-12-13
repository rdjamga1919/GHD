<?php
require_once __DIR__ . '/../src/traitement/forum/outils_forum.php';
require_once __DIR__ . '/../src/repository/ReponseForumRepository.php';

exigerConnexionForum();

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require __DIR__ . '/../src/traitement/forum/traitement_reponse.php';
    exit;
}


// 1. Vérifier l'identifiant de la réponse (entier supérieur ou égal à 1)
$idReponse = lireIdForum($_GET['id_reponse'] ?? null);

// 2. Vérifier que la réponse existe
$reponseRepository = new ReponseForumRepository();
$reponse = $idReponse ? $reponseRepository->findById($idReponse) : null;

if ($reponse === null) {
    $_SESSION['erreurs'] = ["Cette réponse n'existe pas."];
    header('Location: ' . URL_LISTE_SECTIONS);
    exit;
}

// 3. Vérifier que l'utilisateur a accès au canal
$publication = $reponseRepository->findPublication(
        (int) $reponse->getRefPost()
);

if ($publication === null || !peutLireCanal($publication['acces'])) {
    $_SESSION['erreurs'] = ["Vous n'avez pas accès à cette publication."];
    header('Location: ' . URL_LISTE_SECTIONS);
    exit;
}

// 4. Vérifier que l'utilisateur connecté est l'auteur
$urlPublication = URL_DETAIL_PUBLICATION
        . '?id=' . (int) $reponse->getRefPost()
        . '#reponses-titre';

if (!peutModifierReponse($reponse)) {
    $_SESSION['erreurs'] = ["Vous ne pouvez modifier que vos propres réponses."];
    header('Location: ' . $urlPublication);
    exit;
}

// Messages et texte déjà saisi (si le formulaire a été refusé)
$erreurs = $_SESSION['erreurs'] ?? [];
$succes  = $_SESSION['succes']  ?? [];
$valeurs = $_SESSION['valeurs'] ?? [];
unset($_SESSION['erreurs'], $_SESSION['succes'], $_SESSION['valeurs']);

// Formulaire prérempli avec le contenu existant (ou avec la saisie refusée)
$contenu = $valeurs['contenu'] ?? $reponse->getContenu();

$routes = require __DIR__ . '/../config/routes.php';
$pageTitle = 'Modifier ma réponse';
$activePage = 'forum';
$bodyClass = 'forum-layout';
require __DIR__ . '/../views/layouts/header.php';?>

<div class="forum-reponses">

    <h1>Modifier ma réponse</h1>

    <?php require __DIR__ . '/../views/forum/reponses/messagesViews.php'; ?>

    <?php require __DIR__ . '/../views/forum/reponses/modifierReponseView.php'; ?>

    <a class="lien-retour" href="<?= echapper($urlPublication) ?>">
        ← Retour aux réponses
    </a>
</div>

<?php require __DIR__ . '/../views/layouts/footer.php'; ?>
