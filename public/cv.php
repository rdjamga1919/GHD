<?php

session_start();
require_once __DIR__ . '/../src/inclues/authentification.php';

function telechargerCv(string|false $pdf): never
{
    if ($pdf === false || $pdf === '') {
        http_response_code(404);
        exit('CV indisponible.');
    }

    header('Cache-Control: private, no-store');
    header('X-Content-Type-Options: nosniff');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="CV.pdf"');
    echo $pdf;
    exit;
}

if (isset($_GET['candidature'])) {
    requireRole('partenaire');
    $idCandidature = filter_input(INPUT_GET, 'candidature', FILTER_VALIDATE_INT);
    if (!$idCandidature || $idCandidature < 1) {
        http_response_code(404);
        exit('CV indisponible.');
    }
    $db = (new Bdd())->getConnexionBdd();
    $requete = $db->prepare(
        'SELECT c.cv_pdf
         FROM Candidature c
         JOIN Offre o ON o.id_offre = c.ref_offre
         JOIN Partenaire auteur ON auteur.ref_utilisateur = o.ref_utilisateur
         JOIN Partenaire lecteur ON lecteur.ref_entreprise = auteur.ref_entreprise
         WHERE c.id_candidature = ? AND lecteur.ref_utilisateur = ?
           AND c.cv_ref_entreprise = lecteur.ref_entreprise AND c.cv_pdf IS NOT NULL'
    );
    $requete->execute([$idCandidature, (int) $_SESSION['utilisateur_id']]);
    telechargerCv($requete->fetchColumn());
}

requireRole('etudiant');
$idUtilisateur = (int) $_SESSION['utilisateur_id'];
$db = (new Bdd())->getConnexionBdd();
$_SESSION['csrf_cv'] ??= bin2hex(random_bytes(32));
$erreurCv = null;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $jeton = $_POST['csrf'] ?? null;
    if (!is_string($jeton) || !hash_equals($_SESSION['csrf_cv'], $jeton)) {
        http_response_code(403);
        exit('Formulaire expiré.');
    }

    if (($_POST['action'] ?? '') === 'supprimer') {
        $db->prepare('DELETE FROM Cv_profil WHERE ref_utilisateur = ?')->execute([$idUtilisateur]);
        $_SESSION['message_cv'] = 'CV retiré du profil.';
    } else {
        $fichier = $_FILES['cv'] ?? [];
        $pdf = false;
        if (($fichier['error'] ?? null) === UPLOAD_ERR_OK && $fichier['size'] <= 2 * 1024 * 1024
            && is_uploaded_file($fichier['tmp_name'])
            && (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']) === 'application/pdf'
        ) {
            $pdf = file_get_contents($fichier['tmp_name']);
        }

        if ($pdf === false || !str_starts_with($pdf, '%PDF-')) {
            http_response_code(422);
            $erreurCv = 'Choisis un fichier PDF de 2 Mo maximum.';
        } else {
            $requete = $db->prepare(
                'INSERT INTO Cv_profil (ref_utilisateur, pdf) VALUES (?, ?)
                 ON DUPLICATE KEY UPDATE pdf = ?'
            );
            $requete->execute([$idUtilisateur, $pdf, $pdf]);
            $_SESSION['message_cv'] = 'CV enregistré.';
        }
    }

    if ($erreurCv === null) {
        header('Location: cv.php', true, 303);
        exit;
    }
}

if (isset($_GET['telecharger']) && $erreurCv === null) {
    $requete = $db->prepare('SELECT pdf FROM Cv_profil WHERE ref_utilisateur = ?');
    $requete->execute([$idUtilisateur]);
    telechargerCv($requete->fetchColumn());
}

$requete = $db->prepare('SELECT 1 FROM Cv_profil WHERE ref_utilisateur = ?');
$requete->execute([$idUtilisateur]);
$avecCv = (bool) $requete->fetchColumn();
$messageCv = $_SESSION['message_cv'] ?? null;
unset($_SESSION['message_cv']);

$pageTitle = 'Mon CV';
require __DIR__ . '/../views/layouts/header.php';
?>
<section class="container">
    <h1 class="page-title">Mon CV</h1>
    <p>Tu peux joindre une copie de ton CV à chaque candidature. Les copies déjà transmises restent avec les candidatures.</p>
    <?php if ($erreurCv !== null): ?>
        <p role="alert"><?= htmlspecialchars($erreurCv) ?></p>
    <?php elseif ($messageCv !== null): ?>
        <p role="status"><?= htmlspecialchars($messageCv) ?></p>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data" action="cv.php">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf_cv']) ?>">
        <label for="cv">Fichier PDF de 2 Mo maximum</label>
        <input id="cv" type="file" name="cv" accept="application/pdf" required>
        <button class="btn"><?= $avecCv ? 'Remplacer' : 'Enregistrer' ?></button>
        <?php if ($avecCv): ?>
            <a class="btn btn-ghost" href="cv.php?telecharger=1">Télécharger mon CV</a>
            <button class="btn btn-ghost" name="action" value="supprimer" formnovalidate>Retirer du profil</button>
        <?php endif; ?>
    </form>
    <a class="btn btn-ghost" href="profil.php">Mon profil</a>
</section>
<?php require __DIR__ . '/../views/layouts/footer.php'; ?>
