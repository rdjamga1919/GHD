<h1 class="page-title">
    Gestion des utilisateurs
</h1>
<a href="creer_gestionnaire.php" class="btn">Créer un gestionnaire</a>

<p>
    Consultez et gérez les comptes du réseau
    hospitalo-universitaire.
</p>

<!-- Messages de confirmation -->

<?php if ($message !== ''): ?>

    <div class="message message-<?= htmlspecialchars($messageType) ?>">
        <?= htmlspecialchars($message) ?>
    </div>

<?php endif; ?>


<!-- Recherche et filtres -->

<div class="card admin-filtres">

    <form method="GET"
          action="GestionUtilisateurs.php"
          class="admin-filtres-form">

        <div class="admin-filtres-champs">

            <!-- Recherche -->
            <div class="form-group admin-champ-recherche">

                <label for="recherche">
                    Rechercher un utilisateur
                </label>

                <input
                        type="text"
                        id="recherche"
                        name="recherche"
                        class="form-control"
                        placeholder="Nom, prénom ou email"
                        value="<?= htmlspecialchars($recherche) ?>"
                >

            </div>

            <!-- Rôle -->
            <div class="form-group">

                <label for="role">Rôle</label>

                <select id="role"
                        name="role"
                        class="form-control">

                    <option value="">Tous les rôles</option>

                    <?php foreach ($libellesRole as $valeur => $libelle): ?>

                        <option
                                value="<?= htmlspecialchars($valeur) ?>"
                                <?= $role === $valeur ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($libelle) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <!-- Statut -->
            <div class="form-group">

                <label for="statut">Statut</label>

                <select id="statut"
                        name="statut"
                        class="form-control">

                    <option value="">Tous les statuts</option>

                    <?php foreach ($libellesStatut as $valeur => $libelle): ?>

                        <option
                                value="<?= htmlspecialchars($valeur) ?>"
                                <?= $statut === $valeur ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($libelle) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

        </div>

        <!-- Boutons de recherche -->
        <div class="admin-filtres-actions">

            <a href="GestionUtilisateurs.php"
               class="btn btn-secondary">
                Réinitialiser
            </a>

            <button type="submit" class="btn">
                Rechercher
            </button>

        </div>

    </form>

</div>


<!-- Liste des utilisateurs -->

<h2 class="page-subtitle">
    Liste des utilisateurs (<?= count($utilisateurs) ?>)
</h2>

<?php if ($erreurChargement): ?>

    <p class="message message-error">
        Impossible de charger les utilisateurs.
    </p>

<?php elseif (empty($utilisateurs)): ?>

    <p>Aucun utilisateur trouvé.</p>

<?php else: ?>

    <div class="table-wrap">

        <table class="table table-admin">

            <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Statut</th>
                <th>Date de création</th>
                <th>Actions</th>
            </tr>
            </thead>

            <tbody>

            <?php foreach ($utilisateurs as $compte): ?>

                <?php $statutCompte = $compte->getStatut(); ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($compte->getNom()) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($compte->getPrenom()) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($compte->getEmail()) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                                $libellesRole[$compte->getRole()]
                                ?? $compte->getRole()
                        ) ?>
                    </td>

                    <td>
                        <span class="tag tag--<?= $statutCompte ?>">
                            <?= htmlspecialchars(
                                    $libellesStatut[$statutCompte]
                            ) ?>
                        </span>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                                $compte->getDateCreation() ?? '—'
                        ) ?>
                    </td>

                    <td class="actions">

                        <a class="btn btn-secondary"
                           href="DetailUtilisateurs.php?id=<?= (int) $compte->getIdUtilisateur() ?>">
                            Consulter
                        </a>

                        <?php if ($compte->getRole() !== 'gestionnaire'): ?>

                            <form method="POST"
                                  action="GestionUtilisateurs.php">

                                <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= htmlspecialchars($csrf) ?>"
                                >

                                <input
                                        type="hidden"
                                        name="id_utilisateur"
                                        value="<?= (int) $compte->getIdUtilisateur() ?>"
                                >

                                <?php if ($statutCompte === 'en_attente'): ?>

                                    <button
                                            type="submit"
                                            name="action"
                                            value="valider"
                                            class="btn btn-valider"
                                    >
                                        Valider
                                    </button>

                                    <button
                                            type="submit"
                                            name="action"
                                            value="refuser"
                                            class="btn btn-refuser"
                                            onclick="return confirm('Supprimer définitivement cette inscription ?');"
                                    >
                                        Refuser
                                    </button>

                                <?php elseif ($statutCompte === 'actif'): ?>

                                    <button
                                            type="submit"
                                            name="action"
                                            value="bloquer"
                                            class="btn btn-warning"
                                            onclick="return confirm('Bloquer cet utilisateur ?');"
                                    >
                                        Bloquer
                                    </button>

                                <?php elseif ($statutCompte === 'bloque'): ?>

                                    <button
                                            type="submit"
                                            name="action"
                                            value="debloquer"
                                            class="btn btn-valider"
                                    >
                                        Débloquer
                                    </button>

                                <?php endif; ?>

                            </form>

                        <?php endif; ?>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

<?php endif; ?>

