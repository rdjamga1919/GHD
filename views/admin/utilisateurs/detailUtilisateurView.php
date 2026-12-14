<?php
/**
 * Fiche admin d'un utilisateur.
 * Variables attendues : $utilisateur (?Utilisateur), $partenaire (?Partenaire),
 * $entreprise (?Entreprise), $erreurChargement (bool), $libellesRole (array)
 */
$h = static fn($valeur): string => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
?>

<h1 class="page-title">Fiche utilisateur</h1>

<?php if ($erreurChargement): ?>

    <p class="alert alert-error" role="alert">La fiche est momentanément indisponible. Veuillez réessayer.</p>

<?php elseif ($utilisateur === null): ?>

    <p class="alert alert-error" role="alert">Utilisateur introuvable.</p>

<?php else: ?>

    <div class="card">
        <h2>Informations personnelles</h2>
        <div class="profile-field">
            <span class="profile-label">Nom</span>
            <span class="profile-value"><?= $h($utilisateur->getNom()) ?></span>
        </div>
        <div class="profile-field">
            <span class="profile-label">Prénom</span>
            <span class="profile-value"><?= $h($utilisateur->getPrenom()) ?></span>
        </div>
        <div class="profile-field">
            <span class="profile-label">Email</span>
            <span class="profile-value"><?= $h($utilisateur->getEmail()) ?></span>
        </div>
        <div class="profile-field">
            <span class="profile-label">Rôle</span>
            <span class="profile-value">
                <span class="tag tag--<?= $h(strtolower($utilisateur->getRole())) ?>">
                    <?= $h($libellesRole[$utilisateur->getRole()] ?? $utilisateur->getRole()) ?>
                </span>
            </span>
        </div>
        <div class="profile-field">
            <span class="profile-label">Compte</span>
            <span class="profile-value"><?= $utilisateur->estValide() ? 'Validé' : 'En attente de validation' ?></span>
        </div>
        <?php if ($utilisateur->getDateCreation() !== null): ?>
            <div class="profile-field">
                <span class="profile-label">Créé le</span>
                <span class="profile-value"><?= $h(date('d/m/Y à H:i', strtotime($utilisateur->getDateCreation()))) ?></span>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($utilisateur->getRole() === 'partenaire'): ?>
        <div class="card">
            <h2>Entreprise</h2>

            <?php if ($partenaire !== null): ?>
                <div class="profile-field">
                    <span class="profile-label">Poste</span>
                    <span class="profile-value"><?= $h($partenaire->getPoste()) ?></span>
                </div>
            <?php endif; ?>

            <?php if ($entreprise !== null): ?>
                <div class="profile-field">
                    <span class="profile-label">Entreprise</span>
                    <span class="profile-value"><strong><?= $h($entreprise->getNom()) ?></strong></span>
                </div>
                <div class="space-before-md">
                    <a class="btn btn-ghost" href="/GHD/public/entreprise.php?id=<?= (int) $entreprise->getIdEntreprise() ?>">Voir l'entreprise</a>
                </div>
            <?php else: ?>
                <p>Entreprise non renseignée.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

<?php endif; ?>

<p class="space-before-lg">
    <a class="btn btn-secondary" href="/GHD/public/admin/dashboard.php#utilisateurs">← Retour au tableau de bord</a>
</p>