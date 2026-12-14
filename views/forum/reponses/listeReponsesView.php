<?php
/*
 * Vue RÉUTILISABLE : liste des réponses d'une publication, affichées en arbre.
 * Elle peut être incluse dans la page de détail d'une publication.
 *
 * Variable attendue : $reponses
 * (tableau à plat d'objets ReponseForum, voir findByPublication)
 *
 * Il faut aussi avoir chargé outils_forum.php, ReponseForumRepository.php
 * et vérifié les droits d'accès à la publication.
 */

// Regroupe les réponses par parent (0 = réponses directes à la publication)
$idsPresents = [];
foreach ($reponses ?? [] as $r) {
    $idsPresents[(int) $r->getIdReponse()] = true;
}

$parParent = [];
foreach ($reponses ?? [] as $r) {
    $idParentReponse = $r->getRefReponseParent();
    $cle = ($idParentReponse !== null && isset($idsPresents[(int) $idParentReponse])) ? (int) $idParentReponse : 0;
    $parParent[$cle][] = $r;
}

// Affiche les réponses d'un parent, puis leurs enfants (récursif, niveau 1 à PROFONDEUR_MAX)
$afficherReponses = function (int $idParent, int $niveau) use (&$afficherReponses, $parParent): void {
    foreach ($parParent[$idParent] ?? [] as $reponse):
        $idReponse = (int) $reponse->getIdReponse();
        $aDesEnfants = !empty($parParent[$idReponse]);
        ?>

        <article class="card reponse" id="reponse-<?= $idReponse ?>">

            <div class="reponse-entete">

                <strong>
                    <?= echapper($reponse->getPrenomAuteur() . ' ' . $reponse->getNomAuteur()) ?>
                </strong>

                <span class="reponse-date">
                    le <?= echapper(date('d/m/Y à H:i', strtotime($reponse->getDateHeureReponse()))) ?>
                </span>

            </div>

            <p><?= nl2br(echapper($reponse->getContenu())) ?></p>

            <div class="reponse-actions">

                <?php if ($niveau < ReponseForumRepository::PROFONDEUR_MAX): ?>
                    <a class="btn btn-secondary"
                       href="<?= echapper(URL_CREER_REPONSE . '?id_post=' . (int) $reponse->getRefPost() . '&id_parent=' . $idReponse) ?>">
                        Répondre à cette réponse
                    </a>
                <?php endif; ?>

                <?php if (peutSupprimerReponse($reponse)): ?>

                    <?php if ($aDesEnfants): ?>

                        <span class="reponse-info">
                            Suppression impossible : des réponses sont rattachées à ce message.
                        </span>

                    <?php else: ?>

                        <form method="post"
                              action="<?= echapper(URL_LISTE_REPONSES . '?id_post=' . (int) $reponse->getRefPost()) ?>"
                              onsubmit="return confirm('Voulez-vous vraiment supprimer cette réponse ?');">

                            <?= champCsrf() ?>

                            <input type="hidden" name="action" value="supprimer">
                            <input type="hidden" name="id_reponse" value="<?= $idReponse ?>">

                            <button type="submit" class="btn btn-danger">
                                Supprimer
                            </button>

                        </form>

                    <?php endif; ?>

                <?php endif; ?>

            </div>

        </article>

        <?php if ($aDesEnfants): ?>
            <div class="reponse-enfants"
                 style="margin-left:1.5rem; padding-left:.75rem; border-left:3px solid #d0d7de;">
                <?php $afficherReponses($idReponse, $niveau + 1); ?>
            </div>
        <?php endif; ?>

    <?php endforeach;
};
?>

<section>

    <?php if (empty($reponses)): ?>

        <p class="reponses-vide">Aucune réponse pour le moment.</p>

    <?php else: ?>

        <?php $afficherReponses(0, 1); ?>

    <?php endif; ?>

</section>
