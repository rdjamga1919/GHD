<?php
/**
 * Formulaire de création d'un établissement (HTML uniquement, aucune logique métier).
 * Partagé par public/etablissement.php et public/admin/dashboard.php.
 *
 * Variables attendues :
 *   $formAction  string  URL du traitement (chemin valable depuis la page qui inclut la vue)
 *   $formCsrf    string  jeton CSRF
 *   $formValeurs array   nom_etablissement, adresse, site_web (saisie précédente)
 * Variables facultatives :
 *   $formRetour  string|null  valeur fixe de retour, résolue côté serveur (ex. 'admin_dashboard')
 *   $formPrefix  string       préfixe des id HTML (évite les doublons sur une même page)
 */
$formValeurs = $formValeurs ?? [];
$formRetour = $formRetour ?? null;
$formPrefix = $formPrefix ?? 'etablissement';
$hf = static fn($valeur): string => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
?>
<form method="post" action="<?= $hf($formAction) ?>">
    <input type="hidden" name="csrf" value="<?= $hf($formCsrf) ?>">
    <input type="hidden" name="action" value="creer">
    <?php if ($formRetour !== null): ?>
        <input type="hidden" name="retour" value="<?= $hf($formRetour) ?>">
    <?php endif; ?>

    <p>
        <label for="<?= $hf($formPrefix) ?>_nom">Nom de l'établissement</label>
        <input type="text" id="<?= $hf($formPrefix) ?>_nom" name="nom_etablissement" maxlength="150" required
               value="<?= $hf($formValeurs['nom_etablissement'] ?? '') ?>" class="form-control">
    </p>

    <p>
        <label for="<?= $hf($formPrefix) ?>_adresse">Adresse</label>
        <input type="text" id="<?= $hf($formPrefix) ?>_adresse" name="adresse" maxlength="255" required
               value="<?= $hf($formValeurs['adresse'] ?? '') ?>" class="form-control">
    </p>

    <p>
        <label for="<?= $hf($formPrefix) ?>_site_web">Site web</label>
        <input type="url" id="<?= $hf($formPrefix) ?>_site_web" name="site_web" maxlength="255" required
               placeholder="https://www.exemple.fr"
               value="<?= $hf($formValeurs['site_web'] ?? '') ?>" class="form-control">
    </p>

    <button type="submit" class="btn">Ajouter l'établissement</button>
</form>
