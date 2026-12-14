<h1 class="page-title">Créer un gestionnaire</h1>

<?php if ($erreur !== null): ?>
    <p class="alert alert-error" role="alert">
        <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endif; ?>

<?php if ($succes !== null): ?>
    <p class="alert alert-success" role="status">
        <?= htmlspecialchars($succes, ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endif; ?>

<form method="post" action="creer_gestionnaire.php" class="card">
    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">

    <div class="form-group">
        <label for="nom">Nom</label>
        <input id="nom" name="nom" class="form-control"
               autocomplete="family-name" maxlength="100" required>
    </div>

    <div class="form-group">
        <label for="prenom">Prénom</label>
        <input id="prenom" name="prenom" class="form-control"
               autocomplete="given-name" maxlength="100" required>
    </div>

    <div class="form-group">
        <label for="email">Adresse e-mail</label>
        <input id="email" name="email" type="email" class="form-control"
               autocomplete="email" maxlength="150" required>
    </div>

    <div class="cluster">
        <button type="submit" class="btn">Créer le compte</button>
        <a href="GestionUtilisateurs.php" class="btn btn-secondary">Retour aux utilisateurs</a>
    </div>
</form>