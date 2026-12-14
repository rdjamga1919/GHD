<?php
// Variables attendues : $evenement (tableau), $etat (tableau|null), $estInscrit, $connecte, $roleAutorise
// Les places restantes viennent toujours du serveur (recalculées à chaque affichage et à l'inscription).
$idEvenementBloc = (int) $evenement['id_evenement'];
?>
<div class="bloc-inscription">
    <h2>Inscription</h2>

    <?php if ($etat === null): ?>

        <p class="meta">Les inscriptions sont momentanément indisponibles.</p>

    <?php elseif (!$connecte): ?>

        <p class="meta">Connectez-vous pour vous inscrire à un événement.</p>
        <a class="btn" href="connexion.php">Se connecter</a>

    <?php elseif ($estInscrit && $etat['passe']): ?>

        <p><span class="tag">Vous étiez inscrit</span> <span class="tag">Événement terminé</span></p>

    <?php elseif ($estInscrit): ?>

        <p><span class="tag">Vous êtes inscrit</span></p>
        <form method="post" action="../src/traitement/traitement_inscription_evenement.php">
            <input type="hidden" name="csrf" value="<?= echapper($_SESSION['csrf']) ?>">
            <input type="hidden" name="action" value="desinscrire">
            <input type="hidden" name="id_evenement" value="<?= $idEvenementBloc ?>">
            <button type="submit" class="btn btn-secondary">Se désinscrire</button>
        </form>

    <?php elseif ($etat['passe']): ?>

        <p><span class="tag">Événement terminé</span></p>

    <?php elseif (!$roleAutorise): ?>

        <p class="meta">L'inscription est réservée aux étudiants.</p>

    <?php elseif ($etat['places_restantes'] <= 0): ?>

        <p><span class="tag">Complet</span></p>

    <?php else: ?>

        <form method="post" action="../src/traitement/traitement_inscription_evenement.php">
            <input type="hidden" name="csrf" value="<?= echapper($_SESSION['csrf']) ?>">
            <input type="hidden" name="action" value="inscrire">
            <input type="hidden" name="id_evenement" value="<?= $idEvenementBloc ?>">
            <button type="submit" class="btn">S'inscrire</button>
        </form>

    <?php endif; ?>
</div>