<?php
/*
 * Vue : formulaire pour répondre à une publication ou à une réponse.
 * Variables attendues : $idPost (id de la publication) et $contenu (texte déjà saisi, peut être vide)
 * Variables facultatives : $idParent et $parent (ReponseForum) quand on répond à une réponse
 */
$idParent = $idParent ?? null;
$parent   = $parent ?? null;
?>
<form class="card forum-form"
      method="post"
      action="<?= echapper(URL_CREER_REPONSE) ?>">
    <?= champCsrf() ?>

    <input type="hidden" name="action" value="creer">
    <input type="hidden" name="id_post" value="<?= (int) $idPost ?>">
    <?php if ($idParent !== null): ?>
        <input type="hidden" name="id_parent" value="<?= (int) $idParent ?>">
    <?php endif; ?>

    <?php if ($parent !== null): ?>
        <blockquote class="reponse-citation">
            <strong><?= echapper($parent->getPrenomAuteur() . ' ' . $parent->getNomAuteur()) ?></strong>
            <p><?= nl2br(echapper($parent->getContenu())) ?></p>
        </blockquote>
    <?php endif; ?>

    <label for="contenu">
        <?= $parent !== null ? 'Votre réponse à ce message' : 'Votre réponse' ?>
    </label>

    <textarea id="contenu"
              name="contenu"
              rows="6"
              maxlength="2000"
              required><?= echapper($contenu) ?></textarea>

    <button type="submit" class="btn">Publier la réponse</button>

</form>
