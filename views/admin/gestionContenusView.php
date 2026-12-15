<section class="container">
    <h1 class="page-title"><?= htmlspecialchars($pageTitle) ?></h1>
    <a class="btn btn-ghost" href="dashboard.php">Retour au tableau de bord</a>
    <?php if ($erreurGestion !== null): ?>
        <p role="alert"><?= htmlspecialchars($erreurGestion) ?></p>
    <?php elseif ($noticeGestion !== null): ?>
        <p role="status"><?= htmlspecialchars($noticeGestion) ?></p>
    <?php endif; ?>
    <?php if ($module === 'evenements'): ?>
        <p>L’archivage conserve les inscriptions. Les participants ne reçoivent pas de notification automatique.</p>
    <?php endif; ?>

    <?php foreach ($groupes as $type => $groupe): ?>
        <h2><?= htmlspecialchars($groupe['titre']) ?></h2>
        <?php if ($groupe['lignes'] === []): ?>
            <p>Aucun élément.</p>
        <?php endif; ?>
        <?php foreach ($groupe['lignes'] as $element): ?>
            <?php
            $archive = (bool) $element['archive'];
            $visible = (bool) $element['visible'];
            $etat = $type === 'Offre'
                ? ($archive ? 'Fermée' : 'Ouverte')
                : ($archive ? 'Archivé' : ($visible ? 'Visible' : 'Masqué par un élément parent'));
            $action = $type === 'Offre'
                ? ($archive ? 'Rouvrir' : 'Fermer')
                : ($archive ? 'Restaurer' : 'Archiver');
            ?>
            <form method="post" class="card">
                <p>#<?= (int) $element['numero'] ?> · <?= htmlspecialchars($element['libelle']) ?></p>
                <span class="tag"><?= htmlspecialchars($etat) ?></span>
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf_gestion']) ?>">
                <input type="hidden" name="type" value="<?= htmlspecialchars($type) ?>">
                <input type="hidden" name="id" value="<?= (int) $element['numero'] ?>">
                <button class="btn" name="action" value="<?= $archive ? 'restaurer' : 'masquer' ?>">
                    <?= htmlspecialchars($action) ?>
                </button>
            </form>
        <?php endforeach; ?>
    <?php endforeach; ?>
</section>
