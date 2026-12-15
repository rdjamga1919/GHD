<div class="card" id="specialites">

    <div class="split">

        <h2 class="card-title">
            Spécialités médicales
        </h2>

        <span class="tag">
            <?= count($specialites) ?> spécialités
        </span>

    </div>

    <?php if ($erreurSpecialites): ?>

        <div class="alert alert-error">
            Impossible de charger les spécialités.
        </div>

    <?php elseif (empty($specialites)): ?>

        <p>Aucune spécialité référencée.</p>

    <?php else: ?>

        <div class="table-wrap referentiel-table">

            <table class="table">

                <thead>
                <tr>
                    <th>Spécialité</th>
                    <th>Médecins rattachés</th>
                </tr>
                </thead>

                <tbody>

                <?php foreach ($specialites as $specialite): ?>

                    <tr>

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