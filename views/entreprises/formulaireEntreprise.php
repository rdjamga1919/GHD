<?php
/**
 * Formulaire de création d'une entreprise (HTML uniquement, aucune logique métier).
 * Partagé par public/entreprise.php et public/admin/dashboard.php.
 *
 * Variables attendues :
 *   $formAction  string  URL du traitement (chemin valable depuis la page qui inclut la vue)
 *   $formCsrf    string  jeton CSRF
 *   $formValeurs array   nom_entreprise, adresse, site_web (saisie précédente)
 * Variables facultatives :
 *   $formRetour  string|null  valeur fixe de retour, résolue côté serveur (ex. 'admin_dashboard')
 *   $formPrefix  string       préfixe des id HTML (évite les doublons sur une même page)
 */
$formValeurs = $formValeurs ?? [];
$formRetour = $formRetour ?? null;
$formPrefix = $formPrefix ?? 'entreprise';
$hf = static fn($valeur): string => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
?>
<form method="post" action="<?= $hf($formAction) ?>">
    <input type="hidden" name="csrf" value="<?= $hf($formCsrf) ?>">
    <input type="hidden" name="action" value="creer">
    <?php if ($formRetour !== null): ?>
        <input type="hidden" name="retour" value="<?= $hf($formRetour) ?>">
    <?php endif; ?>
    <div class="form-row">
        <div class="form-group">
            <label for="<?= $hf($formPrefix) ?>_nom">Nom</label>
            <input type="text" id="<?= $hf($formPrefix) ?>_nom" name="nom_entreprise" required maxlength="150"
                   value="<?= $hf($formValeurs['nom_entreprise'] ?? '') ?>" placeholder="Nom de l'entreprise" class="form-control">
        </div>
        <div class="form-group">
            <label for="<?= $hf($formPrefix) ?>_adresse">Adresse</label>
            <input type="text" id="<?= $hf($formPrefix) ?>_adresse" name="adresse" required maxlength="255"
                   value="<?= $hf($formValeurs['adresse'] ?? '') ?>" placeholder="Adresse complète" class="form-control">
        </div>
        <div class="form-group">
            <label for="<?= $hf($formPrefix) ?>_site_web">Site web</label>
            <input type="url" id="<?= $hf($formPrefix) ?>_site_web" name="site_web" required maxlength="255"
                   placeholder="https://www.entreprise.fr"
                   value="<?= $hf($formValeurs['site_web'] ?? '') ?>" class="form-control">
        </div>
        <div>
            <button type="submit" class="btn">➕ Ajouter</button>
        </div>
    </div>
</form>