<?php
session_start();

require_once __DIR__ . '/../src/inclues/authentification.php';
require_once __DIR__ . '/../src/repository/CandidatureRepository.php';
require_once __DIR__ . '/../src/repository/OffreRepository.php';

requireRole('partenaire');

$idOffre = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$idOffre || $idOffre <= 0) {
    http_response_code(404);
    exit("Offre introuvable.");
}

$idUtilisateur = (int) $_SESSION['utilisateur_id'];

$offreRepo = new OffreRepository();

$offre = $offreRepo->getOffrePourCandidatures(
        $idOffre,
        $idUtilisateur
);

if ($offre === null) {
    http_response_code(403);
    exit("Vous n'avez pas accès aux candidatures de cette offre.");
}

$candidatureRepo = new CandidatureRepository();

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf'] ?? null;
    if (!is_string($csrf) || !hash_equals($_SESSION['csrf'], $csrf)) {
        http_response_code(403);
        exit('Requête invalide.');
    }

    $idCandidature = filter_input(INPUT_POST, 'id_candidature', FILTER_VALIDATE_INT);
    $decision = $_POST['decision'] ?? null;

    if (!$idCandidature || $idCandidature < 1 || !is_string($decision)
        || !isset(CandidatureRepository::DECISIONS_PARTENAIRE[$decision])
    ) {
        $_SESSION['flash'] = ['erreur', 'Décision invalide.'];
    } else {
        try {
            $traitee = $candidatureRepo->traiterCandidaturePartenaire(
                $idCandidature, $idOffre, $idUtilisateur, $decision
            );
            $message = $decision === 'accepter' ? 'Candidature acceptée.' : 'Candidature refusée.';
            $_SESSION['flash'] = $traitee
                ? ['succes', $message]
                : ['erreur', 'Candidature introuvable ou déjà traitée.'];
        } catch (PDOException $exception) {
            error_log('[GHD][Candidatures] La décision n’a pas pu être enregistrée.');
            $_SESSION['flash'] = ['erreur', 'Impossible de traiter cette candidature pour le moment.'];
        }
    }

    header('Location: candidatures_recues.php?id=' . $idOffre, true, 303);
    exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$statuts = [
    'en_attente' => ['En attente', 'tag--warning'],
    'accepte' => ['Acceptée', 'tag--success'],
    'bloque' => ['Refusée', 'tag--error'],
];

$candidatures = $candidatureRepo->getCandidaturesParOffre(
        $idOffre,
        $idUtilisateur
);
?>
<?php require __DIR__ . '/../views/layouts/header.php'; ?>

<h1 class="page-title">Candidatures reçues</h1>
<h2><?= htmlspecialchars($offre['titre']) ?></h2>

<?php if (is_array($flash)): ?>
    <p class="message message-<?= $flash[0] === 'succes' ? 'succes' : 'erreur' ?>" role="status">
        <?= htmlspecialchars($flash[1]) ?>
    </p>
<?php endif; ?>

<p class="space-after-lg">
    <strong>Nombre de candidatures :</strong> <?= count($candidatures) ?>
</p>

<?php if (empty($candidatures)): ?>

    <div class="alert">
        Aucune candidature reçue pour cette offre.
    </div>

<?php else: ?>

    <?php foreach ($candidatures as $candidature): ?>
        <div class="card">
            <div class="card-header-flex">
                <div>
                    <h3 class="candidate-name">
                        <?= htmlspecialchars($candidature['prenom']) ?>
                        <?= htmlspecialchars($candidature['nom']) ?>
                    </h3>
                    <div class="candidate-meta space-before-xs">
                        <span>📧 <?= htmlspecialchars($candidature['email']) ?></span>
                        <span>📅 Postulé le : <?= htmlspecialchars($candidature['date_candidature']) ?></span>
                        <?php if ($candidature['avec_cv']): ?>
                            <a href="cv.php?candidature=<?= (int) $candidature['id_candidature'] ?>">Télécharger le CV</a>
                        <?php endif; ?>
                    </div>
                </div>

                <?php [$libelle, $tagClass] = $statuts[$candidature['statut']] ?? ['Statut inconnu', 'tag--info']; ?>
                <span class="tag <?= $tagClass ?>"><?= $libelle ?></span>
            </div>

            <?php if (!empty($candidature['motivation'])): ?>
                <div class="motivation-box">
                    <h4>Message de motivation</h4>
                    <p><?= nl2br(htmlspecialchars($candidature['motivation'])) ?></p>
                </div>
            <?php endif; ?>
            <?php if ($candidature['statut'] === 'en_attente'): ?>
                <form method="post" action="candidatures_recues.php?id=<?= (int) $idOffre ?>" class="cluster">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                    <input type="hidden" name="id_candidature" value="<?= (int) $candidature['id_candidature'] ?>">
                    <button class="btn" type="submit" name="decision" value="accepter">Accepter</button>
                    <button class="btn btn-danger" type="submit" name="decision" value="refuser">Refuser</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

<?php endif; ?>

<p class="space-before-lg">
    <a href="offre_detail.php?id=<?= (int) $idOffre ?>" class="btn btn-secondary">
        ← Retour à l'offre
    </a>
</p>

<?php require __DIR__ . '/../views/layouts/footer.php'; ?>
