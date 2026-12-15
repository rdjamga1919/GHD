<?php
/**
 * Page « Mentions légales » : accessible à tous (visiteurs comme utilisateurs connectés).
 *
 * Page autonome : tout le contenu est dans ce fichier (aucune vue séparée).
 *
 * Les informations propres au groupe (éditeur, directeur de publication, hébergeur, contact)
 * sont regroupées dans le tableau $infos ci-dessous : il suffit de les remplacer,
 * sans toucher au reste de la page.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = 'Mentions légales';
$activePage = '';

// À COMPLÉTER par le groupe avant toute mise en ligne publique.
$infos = [
    'site'                  => 'GHD-HSP',
    'editeur'               => '[À compléter : nom du groupe ou de l’organisme éditeur]',
    'adresse'               => '[À compléter : adresse postale]',
    'directeur_publication' => '[À compléter : nom du directeur de la publication]',
    'contact'               => '[À compléter : adresse e-mail de contact]',
    'hebergeur_nom'         => '[À compléter : nom de l’hébergeur]',
    'hebergeur_adresse'     => '[À compléter : adresse de l’hébergeur]',
    'date_maj'              => '15 décembre 2026',
];

// Échappement systématique des sorties HTML
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

require __DIR__ . '/../views/layouts/header.php';
?>

    <div class="container">

        <section class="hero fade-in">
            <p class="eyebrow">INFORMATIONS LÉGALES</p>
            <h1 class="page-title">Mentions légales</h1>
            <p class="lead">
                Dernière mise à jour : <?= e($infos['date_maj']) ?>
            </p>
        </section>

        <section class="section" aria-labelledby="titre-editeur">
            <h2 class="section-title" id="titre-editeur">1. Éditeur du site</h2>
            <div class="prose">
                <p>
                    Le site <strong><?= e($infos['site']) ?></strong> est un projet pédagogique réalisé
                    en équipe dans le cadre du BTS SIO option SLAM
                    (Solutions Logicielles et Applications Métiers).
                </p>
                <p>
                    <strong>Éditeur :</strong> <?= e($infos['editeur']) ?><br>
                    <strong>Adresse :</strong> <?= e($infos['adresse']) ?><br>
                    <strong>Directeur de la publication :</strong> <?= e($infos['directeur_publication']) ?><br>
                    <strong>Contact :</strong> <?= e($infos['contact']) ?>
                </p>
            </div>
        </section>

        <section class="section" aria-labelledby="titre-hebergeur">
            <h2 class="section-title" id="titre-hebergeur">2. Hébergement</h2>
            <div class="prose">
                <p>
                    <strong>Hébergeur :</strong> <?= e($infos['hebergeur_nom']) ?><br>
                    <strong>Adresse :</strong> <?= e($infos['hebergeur_adresse']) ?>
                </p>
            </div>
        </section>

        <section class="section" aria-labelledby="titre-propriete">
            <h2 class="section-title" id="titre-propriete">3. Propriété intellectuelle</h2>
            <div class="prose">
                <p>
                    L’ensemble du contenu du site (textes, mise en page, graphismes, code source) est
                    protégé par le droit d’auteur. Toute reproduction, représentation ou diffusion,
                    totale ou partielle, sans autorisation préalable de l’éditeur est interdite.
                </p>
            </div>
        </section>

        <section class="section" aria-labelledby="titre-donnees">
            <h2 class="section-title" id="titre-donnees">4. Données personnelles</h2>
            <div class="prose">
                <p>
                    Le site respecte le Règlement général sur la protection des données (RGPD)
                    et la loi « Informatique et Libertés ».
                </p>
                <ul>
                    <li>
                        <strong>Données collectées :</strong> nom, prénom, adresse e-mail, mot de passe
                        (conservé uniquement sous forme chiffrée), rôle, et selon le profil : formation,
                        établissement, CV, numéro RPPS, entreprise et poste.
                    </li>
                    <li>
                        <strong>Finalités :</strong> création et gestion du compte, mise en relation des
                        étudiants, médecins et partenaires (annuaire, offres, candidatures, événements, forum),
                        réponse aux demandes adressées à l’assistance.
                    </li>
                    <li>
                        <strong>Accès :</strong> les données ne sont accessibles qu’aux utilisateurs
                        autorisés du site et aux gestionnaires de la plateforme. Elles ne sont ni vendues
                        ni cédées à des tiers.
                    </li>
                    <li>
                        <strong>Durée de conservation :</strong> pendant la durée d’existence du compte.
                        La suppression du compte entraîne la suppression des données associées.
                    </li>
                    <li>
                        <strong>Vos droits :</strong> accès, rectification, effacement, limitation,
                        opposition et portabilité. Pour les exercer, écrivez à
                        <?= e($infos['contact']) ?>. Vous pouvez aussi saisir la CNIL
                        (<a href="https://www.cnil.fr" rel="noopener noreferrer" target="_blank">cnil.fr</a>).
                    </li>
                </ul>
            </div>
        </section>

        <section class="section" aria-labelledby="titre-cookies">
            <h2 class="section-title" id="titre-cookies">5. Cookies</h2>
            <div class="prose">
                <p>
                    Le site utilise uniquement un cookie de session, indispensable à la connexion et à la
                    sécurité des formulaires. Il est supprimé à la déconnexion ou à la fermeture du
                    navigateur. Aucun cookie publicitaire ni de mesure d’audience n’est déposé.
                </p>
            </div>
        </section>

        <section class="section" aria-labelledby="titre-responsabilite">
            <h2 class="section-title" id="titre-responsabilite">6. Responsabilité</h2>
            <div class="prose">
                <p>
                    L’éditeur s’efforce de fournir des informations exactes mais ne garantit ni leur
                    exhaustivité ni l’absence d’erreur. Les contenus publiés par les utilisateurs
                    (offres, publications du forum, messages) restent sous la responsabilité de leurs auteurs.
                    Les informations médicales ne remplacent pas l’avis d’un professionnel de santé.
                </p>
            </div>
        </section>

    </div>

<?php require __DIR__ . '/../views/layouts/footer.php'; ?>