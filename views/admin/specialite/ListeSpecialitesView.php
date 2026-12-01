<h1 class="page-title">
    Spécialités médicales
</h1>

<p>
    Consultez les spécialités médicales référencées
    dans le réseau hospitalo-universitaire.
</p>

<div class="card admin-filtres">

    <h2 class="card-title">
        Liste des spécialités (<?= count($specialites) ?>)
    </h2>

    <?php if ($erreurChargement): ?>

        <div class="alert alert-error">
            Impossible de charger les spécialités.
        </div>

    <?php elseif (empty($specialites)): ?>

        <p>Aucune spécialité référencée.</p>

    <?php else: ?>

        <div class="table-wrap">

            <table class="table">

                <thead>
                <tr>
                    <th>Identifiant</th>
                    <th>Spécialité</th>
                    <th>Médecins rattachés</th>
                </tr>
                </thead>

                <tbody>

                <?php foreach ($specialites as $specialite): ?>

                    <tr>

                        <td>
                            <?= (int) $specialite['id_specialite'] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                    $specialite['libelle_specialite']
                            ) ?>
                        </td>

                        <td>
                            <?= (int) $specialite['nombre_medecins'] ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>