<?php

declare(strict_types=1);

ob_start();
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

$erreur = $_SESSION['reset_error'] ?? null;
unset($_SESSION['reset_error']);

$succes = $_SESSION['reset_success'] ?? null;
unset($_SESSION['reset_success']);
?>
<?php require __DIR__ . '/../views/layouts/header.php'; ?>

    <div class="login-container">
        <h1 class="page-title">Mot de passe oublié</h1>

        <?php if ($erreur): ?>
            <div class="alert">
                <span>⚠️</span>
                <div><?= htmlspecialchars((string) $erreur, ENT_QUOTES, 'UTF-8') ?></div>
            </div>
        <?php endif; ?>

        <?php if ($succes): ?>
            <div class="alert">
                <span>✅</span>
                <div><?= htmlspecialchars((string) $succes, ENT_QUOTES, 'UTF-8') ?></div>
            </div>
        <?php endif; ?>

        <div class="card">
            <p class="lead space-after-md">
                Saisissez votre adresse e-mail pour recevoir un lien de réinitialisation valable 30 minutes.
            </p>

            <form action="../src/traitement/mot_de_passe_oublie_traitement.php" method="POST" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                <div class="form-group space-after-lg">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="votre@email.com" required autocomplete="email">
                </div>

                <button type="submit" class="btn">Envoyer le lien</button>
            </form>
        </div>

        <div class="content-note">
            <p class="lead">
                <a href="connexion.php" class="link-emphasis">Retour à la connexion</a>
            </p>
        </div>
    </div>

<?php require __DIR__ . '/../views/layouts/footer.php'; ?>