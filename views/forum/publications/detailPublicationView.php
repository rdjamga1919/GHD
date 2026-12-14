<article class="container forum-page">

    <?php if ($flash !== null): ?>
        <p class="alert <?= ($flash['type'] ?? '') === 'succes' ? 'alert-success' : 'alert-error' ?>"
           role="status"><?= echapper($flash['message'] ?? '') ?></p>
    <?php endif; ?>

    <h1 class="page-title">
        <?= echapper($publication['titre']) ?>
    </h1>

    <p class="caption">
        Par <?= echapper(trim($publication['auteur_prenom'] . ' ' . $publication['auteur_nom'])) ?>
        — <time><?= echapper($publication['date_heure_creation']) ?></time>
        — <?= echapper($publication['nom_canal']) ?>
    </p>

    <div class="forum-text">
        <?= nl2br(echapper($publication['contenu'])) ?>
    </div>

    <?php if ($erreurSuppression !== null): ?>
        <p class="alert alert-error" role="alert"><?= echapper($erreurSuppression) ?></p>
    <?php endif; ?>
    <?php if ($estAuteur): ?>

        <p class="cluster">
            <a class="btn"
               href="<?= echapper(URL_MODIFIER_PUBLICATION . '?id=' . (int) $publication['id_post']) ?>">
                Modifier
            </a>
        </p>

        <?php if (count($reponses) > 0): ?>
            <p class="card forum-danger">Suppression impossible : cette publication contient des réponses.</p>
        <?php else: ?>
        <form class="card forum-form forum-danger"
              method="post"
              action="<?= echapper(URL_DETAIL_PUBLICATION . '?id=' . (int) $publication['id_post']) ?>">
            <?= champCsrf() ?>

            <input type="hidden"
                   name="action"
                   value="supprimer">

            <p><label class="forum-confirm"><input type="checkbox" name="confirmer_suppression" value="1" required> Je confirme la suppression définitive de ma publication.</label></p>
            <button class="btn forum-btn-danger" type="submit">Supprimer</button>
        </form>
        <?php endif; ?>
    <?php endif; ?>

    <section class="card forum-stack forum-reponses"
             aria-labelledby="reponses-titre">

        <div class="forum-toolbar">

            <h2 class="card-title" id="reponses-titre">
                Réponses (<?= count($reponses) ?>)
            </h2>

            <a class="btn"
               href="<?= echapper(
                       URL_CREER_REPONSE . '?id_post='
                       . (int) $publication['id_post']
               ) ?>">
                Répondre
            </a>

        </div>

        <?php require __DIR__ . '/../reponses/listeReponsesView.php'; ?>

    </section>

    <p>
        <a href="<?= echapper(URL_LISTE_PUBLICATIONS . '?id_canal=' . (int) $publication['ref_canal']) ?>">
            Publications du canal
        </a>
        · <a href="<?= echapper(URL_LISTE_PUBLICATIONS) ?>">Toutes les publications accessibles</a></p>
</article>
