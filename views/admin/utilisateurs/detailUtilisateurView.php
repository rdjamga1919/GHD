<h1 class="page-title">
    Détail de l'utilisateur
</h1>

<a
    href="GestionUtilisateurs.php"
    class="btn btn-secondary"
>
    Retour à la liste
</a>

<?php if ($erreur !== ''): ?>

    <p class="message message-error">
        <?= htmlspecialchars($erreur) ?>
    </p>

<?php elseif ($utilisateur !== null): ?>

    <div class="card">

        <h2 class="page-subtitle">

            <?= htmlspecialchars(
                $utilisateur->getPrenom()
                . ' '
                . $utilisateur->getNom()
            ) ?>

        </h2>

        <p>
            <strong>Identifiant :</strong>
            <?= (int) $utilisateur->getIdUtilisateur() ?>
        </p>

        <p>
            <strong>Nom :</strong>
            <?= htmlspecialchars($utilisateur->getNom()) ?>
        </p>

        <p>
            <strong>Prénom :</strong>
            <?= htmlspecialchars($utilisateur->getPrenom()) ?>
        </p>

        <p>
            <strong>E-mail :</strong>
            <?= htmlspecialchars($utilisateur->getEmail()) ?>
        </p>

        <p>
            <strong>Rôle :</strong>

            <?= htmlspecialchars(
                $libellesRole[$utilisateur->getRole()]
                ?? $utilisateur->getRole()
            ) ?>

        </p>

        <p>
            <strong>Statut :</strong>

            <span class="tag tag--<?= $utilisateur->getStatut() ?>">

    <?= htmlspecialchars(
            $libellesStatut[$utilisateur->getStatut()]
    ) ?>

</span>
        </p>

        <p>
            <strong>Date de création :</strong>

            <?= htmlspecialchars(
                $utilisateur->getDateCreation() ?? '—'
            ) ?>

        </p>

    </div>

<?php endif; ?>