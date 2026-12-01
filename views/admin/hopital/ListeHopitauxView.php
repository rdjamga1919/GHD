<div class="card" id="hopitaux">

    <div class="split">

        <h2 class="card-title">
            Hôpitaux référencés
        </h2>

        <span class="tag">
            <?= count($hopitaux) ?> hôpitaux
        </span>

    </div>

    <?php if ($erreurHopitaux): ?>

        <div class="alert alert-error">
            Impossible de charger les hôpitaux.
        </div>

    <?php elseif (empty($hopitaux)): ?>

        <p>Aucun hôpital référencé.</p>

    <?php else: ?>

        <div class="table-wrap referentiel-table">

            <table class="table">

                <thead>
                    <tr>
                        <th>Nom de l'hôpital</th>
                        <th>Commune</th>
                        <th>Médecins</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($hopitaux as $hopital): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars(
                                    $hopital['nom_hopital']
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $hopital['commune']
                                ) ?>
                            </td>

                            <td>
                                <?= (int) $hopital['nombre_medecins'] ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>