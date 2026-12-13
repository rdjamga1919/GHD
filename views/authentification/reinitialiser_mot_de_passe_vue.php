<?php require __DIR__ . '/../layouts/header.php'; ?>

    <div class="login-container">
        <h1 class="page-title">Réinitialiser mon mot de passe</h1>

        <?php if (!empty($erreur)): ?>
            <p class="alert" role="alert">
                <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <div class="card">
            <form action="/GHD/src/traitement/reinitialiser_mot_de_passe_traitement.php" method="post">
                <input type="hidden" name="token"
                       value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="csrf_token"
                       value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                <div class="form-group space-after-md">
                    <label for="mot_de_passe">Nouveau mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe"
                           class="form-control" autocomplete="new-password" required>
                </div>

                <div class="form-group space-after-lg">
                    <label for="confirmation_mot_de_passe">Confirmer le mot de passe</label>
                    <input type="password" id="confirmation_mot_de_passe"
                           name="confirmation_mot_de_passe" class="form-control"
                           autocomplete="new-password" required>
                </div>

                <button type="submit" class="btn">Changer mon mot de passe</button>
                <a href="/GHD/public/connexion.php" class="btn btn-secondary">Retour à la connexion</a>
            </form>
        </div>
    </div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>