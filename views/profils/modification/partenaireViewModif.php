<?php
// Vue de modification du profil partenaire - GHD-HSP
?>

<h1 class="page-title">Modifier mon profil partenaire</h1>

<?php if ($flash !== null): ?>
    <div class="message message-<?= ($flash[0] ?? '') === 'succes' ? 'succes' : 'erreur' ?>">
        <?= htmlspecialchars($flash[1]) ?>
    </div>
<?php endif; ?>

<?php $utilisateur = $partenaire; require __DIR__ . '/identiteViewModif.php'; ?>

<div class="card">
    <form action="modifier_profil.php" method="POST">

        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">

        <div class="form-group">
            <label for="poste">Poste occupé :</label>
            <input type="text"
                   id="poste"
                   name="poste"
                   class="form-control"
                   value="<?= htmlspecialchars($partenaire->getPoste()) ?>"
                   required>
        </div>


        <button type="submit" class="btn">Enregistrer les modifications</button>

    </form>
</div>

<section class="card">
    <h2>Rattachement à une entreprise</h2>
    <p>Entreprise actuelle · <?= htmlspecialchars($entrepriseActuelle?->getNom() ?? 'Aucune') ?></p>
    <?php if (($demandeRattachement['statut'] ?? null) === 'en_attente'): ?>
        <p>Demande en attente · <?= htmlspecialchars($demandeRattachement['nom_entreprise']) ?></p>
    <?php else: ?>
        <?php if (($demandeRattachement['statut'] ?? null) === 'refusee'): ?>
            <p>Dernière demande refusée · <?= htmlspecialchars($demandeRattachement['nom_entreprise']) ?></p>
        <?php endif; ?>
        <form action="modifier_profil.php" method="post">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
            <input type="hidden" name="action" value="demander_rattachement">
            <label for="entreprise">Entreprise demandée</label>
            <select name="ref_entreprise" id="entreprise" class="form-control" required>
                <option value="">Choisir une entreprise</option>
                <?php foreach ($entreprises as $entreprise): ?>
                    <?php if ((int) $entreprise->getIdEntreprise() === $partenaire->getRefEntreprise()) continue; ?>
                    <option value="<?= (int) $entreprise->getIdEntreprise() ?>"><?= htmlspecialchars($entreprise->getNom()) ?></option>
                <?php endforeach; ?>
            </select>
            <p>Le changement prend effet après validation par un gestionnaire.</p>
            <button type="submit" class="btn">Envoyer la demande</button>
        </form>
    <?php endif; ?>
</section>

<p>
    <a href="profil.php" class="btn btn-ghost">← Retour à mon profil</a>
    <a href="index.php" class="btn btn-ghost">← Retour à l'accueil</a>
</p>