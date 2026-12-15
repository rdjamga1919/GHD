<?php
require_once __DIR__ . '/../src/traitement/forum/outils_forum.php';
require_once __DIR__ . '/../src/repository/CanalForumRepository.php';

exigerConnexionForum();

$sections = [];
$participations = [];
$erreur = null;
$erreurActivite = false;
$estAdmin = estAdminForum();

try {
    $tous = (new CanalForumRepository())->getAllCanalForum();
    $sections = array_values(array_filter($tous, fn(CanalForum $canal) => peutConsulterCanalForum($canal)));
} catch (PDOException $exception) {
    error_log('[GHD][Forum] Lecture des sections impossible.');
    $erreur = 'Les sections sont momentanément indisponibles.';
}

try {
    $moi = (int) $_SESSION['utilisateur_id'];
    $db = (new Bdd())->getConnexionBdd();
    $requete = $db->prepare(
        "SELECT p.id_post, p.titre, p.ref_utilisateur, c.acces,
                (SELECT COUNT(*) FROM Ghd_reponses r WHERE r.ref_post = p.id_post AND r.ref_utilisateur = ?) AS total
         FROM Ghd_posts p JOIN Ghd_canaux c ON c.id_canal = p.ref_canal
         WHERE p.ref_utilisateur = ?
            OR EXISTS (SELECT 1 FROM Ghd_reponses r WHERE r.ref_post = p.id_post AND r.ref_utilisateur = ?)
         ORDER BY p.date_heure_creation DESC, p.id_post DESC"
    );
    $requete->execute([$moi, $moi, $moi]);
    $participations = array_filter(
        $requete->fetchAll(PDO::FETCH_ASSOC),
        fn(array $publication) => peutLireCanal($publication['acces'])
    );
} catch (PDOException $exception) {
    error_log('[GHD][Forum] Lecture de l’activité impossible.');
    $erreurActivite = true;
}

$flash = lireMessageFlashForum();
$pageTitle = 'Sections du forum';
$activePage = 'forum';
$bodyClass = 'forum-layout';
require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/forum/sections/listeSectionsView.php';
?>
<section class="container">
    <h2>Mes publications et participations</h2>
    <?php if ($erreurActivite): ?>
        <p>Ton activité est momentanément indisponible.</p>
    <?php elseif ($participations === []): ?>
        <p>Aucune participation visible.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($participations as $publication): ?>
                <li>
                    <a href="publication.php?id=<?= (int) $publication['id_post'] ?>">
                        <?= htmlspecialchars($publication['titre']) ?>
                    </a>
                    <?php if ((int) $publication['ref_utilisateur'] === $moi): ?> · Ma publication<?php endif; ?>
                    · Mes réponses (<?= (int) $publication['total'] ?>)
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../views/layouts/footer.php'; ?>
