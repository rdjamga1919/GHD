<?php
// Variables attendues : $evenement (tableau|null), $participants (tableau), $erreur (string|null)
if (!function_exists('echapper')) {
    function echapper($valeur): string
    {
        return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
    }
}
$idEvenementVue = $idEvenement;
$capacite = (int) ($evenement['nombre_place'] ?? 0);

?>

<section class="page-evenement">
    <p><a class="lien-retour" href="evenement.php?id=<?= $idEvenementVue ?>">← Retour à l'événement</a></p>

    <h1 class="page-title">Participants</h1>
    <?php if ($evenement !== null): ?>
        <p class="meta"><?= echapper($evenement['titre']) ?></p>
    <?php endif; ?>

    <?php if ($erreur !== null): ?>
        <p class="alert alert-error"><?= echapper($erreur) ?></p>

    <?php elseif (empty($participants)): ?>
        <p class="message">Aucune inscription pour le moment.</p>

    <?php else: ?>
        <p><strong><?= count($participants) ?></strong> inscrit<?= count($participants) > 1 ? 's' : '' ?> sur <?= $capacite ?> places.</p>
        <div class="table-wrap">
            <table class="table">
                <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Formation</th>
                    <th>Établissement</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($participants as $participant): ?>
                    <tr>
                        <td><?= echapper($participant['nom']) ?></td>
                        <td><?= echapper($participant['prenom']) ?></td>
                        <td><?= echapper($participant['email']) ?></td>
                        <td><?= echapper($participant['formation'] ?? '—') ?></td>
                        <td><?= echapper($participant['nom_etablissement'] ?? '—') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
