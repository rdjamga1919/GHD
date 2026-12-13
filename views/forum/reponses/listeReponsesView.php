<?php
/*
 * Vue RÉUTILISABLE : liste des réponses d'une publication.
 * Elle peut être incluse dans la page de détail d'une publication.
 *
 * Variable attendue : $reponses
 * (tableau d'objets ReponseForum, voir findByPublication)
 *
 * Il faut aussi avoir chargé outils_forum.php
 * et vérifié les droits d'accès à la publication.
 */
?>

<section>

    <?php if (empty($reponses)): ?>

        <p class="reponses-vide">Aucune réponse pour le moment.</p>

    <?php else: ?>

        <?php foreach ($reponses as $reponse): ?>

            <article class="card reponse">

                <div class="reponse-entete">

                    <strong>
                        <?= echapper($reponse->getPrenomAuteur() . ' ' . $reponse->getNomAuteur()) ?>
                    </strong>

                    <span class="reponse-date">
                        le <?= echapper(date('d/m/Y à H:i', strtotime($reponse->getDateHeureReponse()))) ?>
                    </span>

                </div>

                <p><?= nl2br(echapper($reponse->getContenu())) ?></p>

                <?php if (peutModifierReponse($reponse) || peutSupprimerReponse($reponse)): ?>

                    <div class="reponse-actions">

                        <?php if (peutModifierReponse($reponse)): ?>

                            <a class="btn"
                               href="<?= URL_MODIFIER_REPONSE ?>?id_reponse=<?= (int) $reponse->getIdReponse() ?>">
                                Modifier
                            </a>

                        <?php endif; ?>

                        <?php if (peutSupprimerReponse($reponse)): ?>

                            <form method="post"
                                  action="<?= URL_LISTE_REPONSES ?>?id_post=<?= (int) $reponse->getRefPost() ?>"
                                  onsubmit="return confirm('Voulez-vous vraiment supprimer cette réponse ?');">

                                <?= champCsrf() ?>

                                <input type="hidden" name="action" value="supprimer">

                                <input type="hidden"
                                       name="id_reponse"
                                       value="<?= (int) $reponse->getIdReponse() ?>">

                                <button type="submit" class="btn btn-danger">
                                    Supprimer
                                </button>

                            </form>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>

            </article>

        <?php endforeach; ?>

    <?php endif; ?>

</section>