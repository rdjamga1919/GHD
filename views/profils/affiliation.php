<?php
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$ecole = $_SESSION['role'] === 'etudiant';
$libelle = $ecole ? 'établissement' : 'entreprise';
$lie = $ecole ? $etudiant->getRefEtablissement() : $partenaire->getRefEntreprise();
?>
<section class="card" id="affiliation">
    <h2>Mon rattachement</h2>
    <?php if (isset($_SESSION['info_structure'])): ?>
        <p role="status"><?= htmlspecialchars($_SESSION['info_structure']) ?></p>
        <?php unset($_SESSION['info_structure']); ?>
    <?php endif; ?>
    <a class="btn" href="modifier_profil.php">Choisir mon <?= $libelle ?></a>
    <?php if ($derniere): ?>
        <p>Dernière demande pour <?= htmlspecialchars($derniere['nom']) ?> ·
            <?= ['en_attente'=>'En attente', 'acceptee'=>'Acceptée', 'refusee'=>'Refusée'][$derniere['statut']] ?>
        </p>
    <?php endif; ?>
    <?php if ($lie === null && ($derniere['statut'] ?? '') !== 'en_attente'): ?>
        <details>
            <summary>Mon <?= $libelle ?> manque dans la liste</summary>
            <form action="demande_structure.php" method="post">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                <label>Nom <input class="form-control" name="nom" maxlength="150" required></label>
                <label>Adresse <input class="form-control" name="adresse" maxlength="255" required></label>
                <label>Site officiel <input class="form-control" name="site" type="url" placeholder="https://…" maxlength="255" required></label>
                <button class="btn">Envoyer au gestionnaire</button>
            </form>
        </details>
    <?php endif; ?>
</section>
