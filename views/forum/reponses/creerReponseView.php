<?php
/*
 * Vue : formulaire pour répondre à une publication.
 * Variables attendues : $idPost (id de la publication) et $contenu (texte déjà saisi, peut être vide)
 */
?>
<form class="card forum-form"
      method="post"
      action="<?= echapper(URL_CREER_REPONSE) ?>">
    <?= champCsrf() ?>

    <input type="hidden" name="action" value="creer">
    <input type="hidden" name="id_post" value="<?= (int) $idPost ?>">

    <label for="contenu">Votre réponse</label>

    <textarea id="contenu"
              name="contenu"
              rows="6"
              maxlength="2000"
              required><?= echapper($contenu) ?></textarea>

    <button type="submit" class="btn">Publier la réponse</button>

</form>