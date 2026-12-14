<?php
// Vue du profil partenaire - GHD-HSP
?>

<h1 class="page-title">Mon profil partenaire</h1>

<div class="card">
    <h2>Informations personnelles</h2>
    <div class="profile-field">
        <span class="profile-label">Nom</span>
        <span class="profile-value"><?= htmlspecialchars($partenaire->getNom()) ?></span>
    </div>
    <div class="profile-field">
        <span class="profile-label">Prénom</span>
        <span class="profile-value"><?= htmlspecialchars($partenaire->getPrenom()) ?></span>
    </div>
    <div class="profile-field">
        <span class="profile-label">Email</span>
        <span class="profile-value"><?= htmlspecialchars($partenaire->getEmail()) ?></span>
    </div>
    <div class="profile-field">
        <span class="profile-label">Poste</span>
        <span class="profile-value"><?= htmlspecialchars($partenaire->getPoste()) ?></span>
    </div>
</div>

<div class="card">
    <h2>Mon entreprise</h2>

    <?php if ($entreprise !== null): ?>
        <div class="profile-field">
            <span class="profile-label">Nom</span>
            <span class="profile-value"><strong><?= htmlspecialchars($entreprise->getNom()) ?></strong></span>
        </div>
        <div class="profile-field">
            <span class="profile-label">Adresse</span>
            <span class="profile-value"><?= htmlspecialchars($entreprise->getAdresse()) ?></span>
        </div>
        <div class="profile-field">
            <span class="profile-label">Site web</span>
            <span class="profile-value">
                <a href="<?= htmlspecialchars($entreprise->getSiteWeb()) ?>" target="_blank" rel="noopener noreferrer" class="text-primary">
                    <?= htmlspecialchars($entreprise->getSiteWeb()) ?>
                </a>
            </span>
        </div>

        <div class="space-before-md">
            <a href="entreprise.php?id=<?= (int) $entreprise->getIdEntreprise() ?>" class="btn btn-ghost">
                Voir mon entreprise
            </a>
        </div>
    <?php else: ?>
        <p>Aucune entreprise trouvée.</p>
    <?php endif; ?>
</div>

<section class="card">
    <h2>Offres</h2>

    <div class="cluster">
        <a href="creer_offre.php" class="btn">Créer une offre</a>
        <a href="offres.php" class="btn btn-secondary">Voir les offres</a>
    </div>
</section>

<section class="card">
    <h2>Événements</h2>

    <div class="cluster">
        <a href="evenement_creer.php" class="btn">Créer un événement</a>
        <a href="evenements.php" class="btn btn-secondary">Voir les événements</a>
    </div>
</section>

<section class="card">
    <h2>Forum</h2>

    <div class="cluster">
        <a href="forum.php" class="btn btn-secondary">Voir les sections accessibles</a>
        <a href="creer_publication.php" class="btn">Créer une publication</a>
    </div>
</section>

<div>
    <a href="modifier_profil.php" class="btn">Modifier mon profil</a>
</div>
