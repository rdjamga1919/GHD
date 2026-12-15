<?php
session_start();
require_once __DIR__ . '/../../src/inclues/authentification.php';
requireRole('gestionnaire');
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$pdo = (new Bdd())->getConnexionBdd();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    $decision = $_POST['decision'] ?? '';
    if (!$id || $id < 1 || !in_array($decision, ['acceptee','refusee'], true)
        || !is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        http_response_code(403);
        exit('Requête invalide.');
    }
    try {
        $pdo->beginTransaction();
        $q = $pdo->prepare("SELECT * FROM Demande_structure WHERE id_demande=? AND statut='en_attente' FOR UPDATE");
        $q->execute([$id]);
        $d = $q->fetch(PDO::FETCH_ASSOC);
        if (!$d) {
            throw new DomainException('Demande déjà traitée ou introuvable.');
        }
        if ($decision === 'acceptee') {
            [$table,$suffixe,$profil] = match ($d['type_structure']) {
                'etablissement' => ['Etablissement','etablissement','Etudiant'],
                'entreprise' => ['Entreprise','entreprise','Partenaire']
            };
            $q = $pdo->prepare("SELECT id_$suffixe, nom_$suffixe FROM $table WHERE site_web=? FOR UPDATE");
            $q->execute([$d['site_web']]);
            $structure = $q->fetch(PDO::FETCH_NUM);
            if ($structure && $structure[1] !== $d['nom']) {
                throw new DomainException('Site déjà utilisé sous un autre nom. Vérifie la demande avant de la refuser.');
            }
            if (!$structure) {
                $q = $pdo->prepare("INSERT INTO $table (nom_$suffixe,adresse,site_web) VALUES (?,?,?)");
                $q->execute([$d['nom'],$d['adresse'],$d['site_web']]);
            }
            $ref = $structure ? $structure[0] : $pdo->lastInsertId();
            $q = $pdo->prepare("UPDATE $profil SET ref_$suffixe=? WHERE ref_utilisateur=? AND ref_$suffixe IS NULL");
            $q->execute([$ref,$d['ref_utilisateur']]);
            if ($q->rowCount() !== 1) {
                throw new DomainException('Profil déjà rattaché ou absent. Ajout annulé. Tu peux refuser cette demande.');
            }
        }
        $pdo->prepare('UPDATE Demande_structure SET statut=? WHERE id_demande=?')->execute([$decision,$id]);
        $pdo->commit();
        $_SESSION['decision_structure'] = $decision === 'acceptee' ? 'Rattachement effectué.' : 'Demande refusée.';
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $_SESSION['decision_structure'] = $e instanceof DomainException ? $e->getMessage() : 'Traitement impossible. Actualise puis réessaie.';
    }
    header('Location: demandes.php', true, 303);
    exit;
}
$demandes = $pdo->query("SELECT d.*,u.prenom,u.nom AS famille FROM Demande_structure d
    JOIN Utilisateur u ON u.id_utilisateur=d.ref_utilisateur WHERE d.statut='en_attente' ORDER BY d.id_demande")->fetchAll(PDO::FETCH_ASSOC);
$pageTitle = 'Demandes de structures';
require __DIR__ . '/../../views/layouts/header.php';
?>
<section class="admin-dashboard">
    <a href="dashboard.php">Retour au tableau de bord</a>
    <p><a class="btn" href="rattachements_partenaires.php">Valider les rattachements des partenaires</a></p>
    <h1>Demandes en attente (<?= count($demandes) ?>)</h1>
    <p role="status"><?= htmlspecialchars($_SESSION['decision_structure'] ?? '') ?></p>
    <?php unset($_SESSION['decision_structure']); ?>
    <?php foreach ($demandes as $d): ?>
        <article class="card">
            <h2><?= htmlspecialchars($d['type_structure'].' · '.$d['nom']) ?></h2>
            <p><?= htmlspecialchars($d['prenom'].' '.$d['famille'].' — '.$d['adresse'].' — '.$d['site_web']) ?></p>
            <form method="post">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                <input type="hidden" name="id" value="<?= (int) $d['id_demande'] ?>">
                <button class="btn" name="decision" value="acceptee">Valider et rattacher</button>
                <button class="btn btn-ghost" name="decision" value="refusee">Refuser</button>
            </form>
        </article>
    <?php endforeach; ?>
</section>
<?php require __DIR__ . '/../../views/layouts/footer.php'; ?>
