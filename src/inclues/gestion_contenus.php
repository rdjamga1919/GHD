<?php

session_start();
require_once __DIR__ . '/authentification.php';
requireRole('gestionnaire');

[$pageTitle, $types] = match ($module) {
    'offres' => ['Gestion des offres', [
        'Offre' => ['id_offre', 'titre', 'Offres', null],
    ]],
    'evenements' => ['Gestion des événements', [
        'Evenement' => ['id_evenement', 'titre', 'Événements', 'Ghd_evenements'],
    ]],
    'forum' => ['Modération du forum', [
        'Canal_forum' => ['id_canal', 'nom_canal', 'Sections', 'Ghd_canaux'],
        'Post_forum' => ['id_post', 'titre', 'Publications', 'Ghd_posts'],
        'Reponse_forum' => ['id_reponse', 'contenu', 'Réponses', 'Ghd_reponses'],
    ]],
};
$_SESSION['csrf_gestion'] ??= bin2hex(random_bytes(32));
$activePage = 'admin';
$groupes = [];
$erreurGestion = null;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $type = $_POST['type'] ?? null;
    $action = $_POST['action'] ?? null;
    $jeton = $_POST['csrf'] ?? null;
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!is_string($jeton) || !hash_equals($_SESSION['csrf_gestion'], $jeton)
        || !is_string($type) || !isset($types[$type])
        || !in_array($action, ['masquer', 'restaurer'], true) || !$id
    ) {
        http_response_code(403);
        exit('Action refusée.');
    }
    [$cle] = $types[$type];
    $masquer = $action === 'masquer';
    if ($type === 'Offre') {
        $miseAJour = $masquer ? "etat = 'fermee' WHERE etat = 'ouverte'" : "etat = 'ouverte' WHERE etat = 'fermee'";
    } else {
        $miseAJour = $masquer ? 'archive_le = NOW() WHERE archive_le IS NULL' : 'archive_le = NULL WHERE archive_le IS NOT NULL';
    }

    try {
        $db = (new Bdd())->getConnexionBdd();
        $requete = $db->prepare("UPDATE $type SET $miseAJour AND $cle = ?");
        $requete->execute([$id]);
        $_SESSION['notice_gestion'] = $requete->rowCount()
            ? 'Modification enregistrée.'
            : 'État déjà appliqué ou élément introuvable.';
        header("Location: gestion_$module.php", true, 303);
        exit;
    } catch (PDOException $exception) {
        error_log('[GHD][Administration] Mise à jour du contenu impossible.');
        http_response_code(503);
        $erreurGestion = 'La modification est momentanément indisponible.';
    }
}

try {
    $db = (new Bdd())->getConnexionBdd();
    foreach ($types as $table => [$cle, $champ, $titre, $vue]) {
        if ($vue === null) {
            $sql = "SELECT $cle AS numero, $champ AS libelle, etat = 'fermee' AS archive,
                           etat = 'ouverte' AS visible FROM $table ORDER BY $cle DESC";
        } else {
            $sql = "SELECT t.$cle AS numero, t.$champ AS libelle, t.archive_le IS NOT NULL AS archive,
                           v.$cle IS NOT NULL AS visible
                    FROM $table t LEFT JOIN $vue v ON v.$cle = t.$cle ORDER BY t.$cle DESC";
        }
        $groupes[$table] = ['titre' => $titre, 'lignes' => $db->query($sql)->fetchAll(PDO::FETCH_ASSOC)];
    }
} catch (PDOException $exception) {
    error_log('[GHD][Administration] Chargement des contenus impossible.');
    http_response_code(503);
    $erreurGestion = 'Les contenus sont momentanément indisponibles.';
}

$noticeGestion = $_SESSION['notice_gestion'] ?? null;
unset($_SESSION['notice_gestion']);
require __DIR__ . '/../../views/layouts/header.php';
require __DIR__ . '/../../views/admin/gestionContenusView.php';
require __DIR__ . '/../../views/layouts/footer.php';
