<?php

session_start();
require_once __DIR__ . '/../../src/inclues/authentification.php';
requireRole('gestionnaire');
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$db = (new Bdd())->getConnexionBdd();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    $decision = $_POST['decision'] ?? null;
    $jeton = $_POST['csrf'] ?? null;
    if (!$id || $id < 1 || !in_array($decision, ['acceptee', 'refusee'], true)
        || !is_string($jeton) || !hash_equals($_SESSION['csrf'], $jeton)
    ) {
        http_response_code(403);
        exit('Requête invalide.');
    }

    try {
        $db->beginTransaction();
        $requete = $db->prepare(
            "SELECT ref_utilisateur, ref_entreprise FROM Demande_rattachement_partenaire
             WHERE id_demande = ? AND statut = 'en_attente' FOR UPDATE"
        );
        $requete->execute([$id]);
        $demande = $requete->fetch(PDO::FETCH_ASSOC);
        if (!$demande) {
            throw new DomainException('Demande introuvable ou déjà traitée.');
        }

        if ($decision === 'acceptee') {
            $requete = $db->prepare(
                "UPDATE Partenaire p JOIN Utilisateur u ON u.id_utilisateur = p.ref_utilisateur
                 SET p.ref_entreprise = ?
                 WHERE p.ref_utilisateur = ? AND u.role = 'partenaire' AND u.statut = 'actif'"
            );
            $requete->execute([$demande['ref_entreprise'], $demande['ref_utilisateur']]);
            if ($requete->rowCount() !== 1) {
                throw new DomainException('Le compte doit être actif et le rattachement doit encore être à modifier. Tu peux refuser la demande.');
            }
        }

        $db->prepare(
            'UPDATE Demande_rattachement_partenaire SET statut = ?, ref_gestionnaire = ?, decision_le = NOW()
             WHERE id_demande = ?'
        )->execute([$decision, (int) $_SESSION['utilisateur_id'], $id]);
        $db->commit();
        $_SESSION['message_rattachement'] = $decision === 'acceptee' ? 'Rattachement validé.' : 'Demande refusée.';
    } catch (Throwable $exception) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        $_SESSION['message_rattachement'] = $exception instanceof DomainException
            ? $exception->getMessage()
            : 'Traitement momentanément indisponible.';
    }
    header('Location: rattachements_partenaires.php', true, 303);
    exit;
}

$demandes = $db->query(
    "SELECT d.id_demande, u.nom, u.prenom, u.email, u.statut AS statut_compte,
            actuelle.nom_entreprise AS entreprise_actuelle, cible.nom_entreprise AS entreprise_cible
     FROM Demande_rattachement_partenaire d
     JOIN Partenaire p ON p.ref_utilisateur = d.ref_utilisateur
     JOIN Utilisateur u ON u.id_utilisateur = p.ref_utilisateur
     JOIN Entreprise cible ON cible.id_entreprise = d.ref_entreprise
     LEFT JOIN Entreprise actuelle ON actuelle.id_entreprise = p.ref_entreprise
     WHERE d.statut = 'en_attente' ORDER BY d.id_demande"
)->fetchAll(PDO::FETCH_ASSOC);
$message = $_SESSION['message_rattachement'] ?? null;
unset($_SESSION['message_rattachement']);
$pageTitle = 'Rattachements des partenaires';
$activePage = 'admin';
require __DIR__ . '/../../views/layouts/header.php';
?>
<section class="admin-dashboard">
    <a class="btn btn-ghost" href="demandes.php">Demandes de structures</a>
    <h1>Rattachements en attente</h1>
    <p>Vérifie que le partenaire représente l’entreprise demandée avant de valider.</p>
    <?php if ($message !== null): ?><p role="status"><?= htmlspecialchars($message) ?></p><?php endif; ?>
    <?php if ($demandes === []): ?><p>Aucune demande en attente.</p><?php endif; ?>
    <?php foreach ($demandes as $demande): ?>
        <article class="card">
            <h2><?= htmlspecialchars($demande['prenom'] . ' ' . $demande['nom']) ?></h2>
            <p><?= htmlspecialchars($demande['email']) ?> · <?= htmlspecialchars($demande['statut_compte']) ?></p>
            <p><?= htmlspecialchars($demande['entreprise_actuelle'] ?? 'Aucune entreprise') ?>
                → <?= htmlspecialchars($demande['entreprise_cible']) ?></p>
            <form method="post">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                <input type="hidden" name="id" value="<?= (int) $demande['id_demande'] ?>">
                <?php if ($demande['statut_compte'] === 'actif'): ?>
                    <button class="btn" name="decision" value="acceptee">Valider</button>
                <?php endif; ?>
                <button class="btn btn-ghost" name="decision" value="refusee">Refuser</button>
            </form>
        </article>
    <?php endforeach; ?>
</section>
<?php require __DIR__ . '/../../views/layouts/footer.php'; ?>
