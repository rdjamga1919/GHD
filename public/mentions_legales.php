<?php
/**
 * Page « Mentions légales » : accessible à tous (visiteurs comme utilisateurs connectés).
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
    'editeurs'               => '[Les Mastagouin]',
    'adresse'               => '[777 avenue de la joie]',
    'directeur_publication' => '[Ngakosso Ibara Onésime et Djanja Rosie]',
    'contact'               => '[0695029363]',
    'hebergeur_nom'         => '[Lemoine Sébastien]',
    'hebergeur_adresse'     => '[Adresse à renseigner]',
    'date_maj'              => '15 décembre 2026',
];

// Échappement systématique des sorties HTML
function e(string $texte): string
{
    return htmlspecialchars($texte, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/legal/mentionsLegalesView.php';
require __DIR__ . '/../views/layouts/footer.php';