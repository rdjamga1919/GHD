<div class="page-header">
    <h1>
        <?= htmlspecialchars(
            $utilisateur->getPrenom() . ' ' . $utilisateur->getNom(),
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </h1>
    <span class="tag tag--partenaire">Partenaire</span>
</div>

<div class="card">
    <h2>Entreprise</h2>

    <p>
        <?= htmlspecialchars(
            $entreprise !== null ? $entreprise->getNom() : 'Non renseignée',
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </p>
</div>
