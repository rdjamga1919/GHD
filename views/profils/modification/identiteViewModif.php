<?php
// Partie commune « Informations personnelles » des vues de modification de profil - GHD-HSP
// Variable attendue : $utilisateur (l'étudiant, le médecin ou le partenaire connecté).
// Le formulaire est traité par modifier_profil.php (action « modifier_identite »).
?>

<div class="card">
    <h2>Informations personnelles</h2>
    <form method="post" action="modifier_profil.php">

        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
        <input type="hidden" name="action" value="modifier_identite">

        <div class="form-group">
            <label for="identite_nom">Nom :</label>
            <input type="text"
                   id="identite_nom"
                   name="nom"
                   class="form-control"
                   value="<?= htmlspecialchars($utilisateur->getNom()) ?>"
                   maxlength="<?= (int) IDENTITE_NOM_MAX ?>"
                   autocomplete="family-name"
                   required>
        </div>

        <div class="form-group">
            <label for="identite_prenom">Prénom :</label>
            <input type="text"
                   id="identite_prenom"
                   name="prenom"
                   class="form-control"
                   value="<?= htmlspecialchars($utilisateur->getPrenom()) ?>"
                   maxlength="<?= (int) IDENTITE_PRENOM_MAX ?>"
                   autocomplete="given-name"
                   required>
        </div>

        <div class="form-group">
            <label for="identite_email">Adresse e-mail :</label>
            <input type="email"
                   id="identite_email"
                   name="email"
                   class="form-control"
                   value="<?= htmlspecialchars($utilisateur->getEmail()) ?>"
                   maxlength="<?= (int) IDENTITE_EMAIL_MAX ?>"
                   autocomplete="email"
                   required>
            <p class="caption">Cette adresse sert à vous connecter.</p>
        </div>

        <div class="form-group space-after-lg">
            <label for="identite_mdp">Mot de passe actuel :</label>
            <input type="password"
                   id="identite_mdp"
                   name="mot_de_passe_actuel"
                   class="form-control"
                   autocomplete="current-password">
            <p class="caption">Obligatoire uniquement si vous changez d'adresse e-mail.</p>
        </div>

        <button type="submit" class="btn">Enregistrer mes informations</button>

    </form>
</div>
