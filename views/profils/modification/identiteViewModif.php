<?php
require_once __DIR__ . '/../../../src/repository/UtilisateurRepository.php';

$utilisateurIdentite = (new UtilisateurRepository())->findById((int) $_SESSION['utilisateur_id']);
?>

<?php if ($utilisateurIdentite !== null): ?>
    <section class="carte carte-identite">
        <h3>Informations personnelles</h3>

        <form method="post" action="modifier_profil.php">
            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
            <input type="hidden" name="action" value="modifier_identite">

            <p>
                <label for="nom">Nom</label><br>
                <input type="text" id="nom" name="nom" maxlength="100" required
                       value="<?= htmlspecialchars($utilisateurIdentite->getNom()) ?>">
            </p>
            <p>
                <label for="prenom">Prénom</label><br>
                <input type="text" id="prenom" name="prenom" maxlength="100" required
                       value="<?= htmlspecialchars($utilisateurIdentite->getPrenom()) ?>">
            </p>
            <p>
                <label for="email">E-mail</label><br>
                <input type="email" id="email" name="email" maxlength="255" required
                       value="<?= htmlspecialchars($utilisateurIdentite->getEmail()) ?>">
            </p>
            <p>
                <label for="mot_de_passe_actuel">Mot de passe actuel (uniquement pour changer d'e-mail)</label><br>
                <input type="password" id="mot_de_passe_actuel" name="mot_de_passe_actuel" autocomplete="current-password">
            </p>

            <button type="submit">Enregistrer mes informations</button>
        </form>
    </section>
<?php endif; ?>