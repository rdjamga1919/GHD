<?php

session_start();

require_once __DIR__ . '/../src/inclues/authentification.php';
require_once __DIR__ . '/../src/repository/UtilisateurRepository.php';

requireLogin();

$rolesAutorises = ['etudiant', 'medecin', 'partenaire'];

if (!in_array($_SESSION['role'] ?? '', $rolesAutorises, true)) {
    http_response_code(403);
    exit('Accès refusé.');
}

$idDestinataire = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if (!$idDestinataire || $idDestinataire === (int) $_SESSION['utilisateur_id']) {
    http_response_code(404);
    exit('Profil introuvable.');
}

$destinataire = (new UtilisateurRepository())->findById($idDestinataire);

if (
    $destinataire === null
    || !$destinataire->estActif()
    || !in_array($destinataire->getRole(), $rolesAutorises, true)
) {
    http_response_code(404);
    exit('Profil introuvable.');
}

$nomComplet = $destinataire->getPrenom() . ' ' . $destinataire->getNom();
$pageTitle = 'Contacter ' . $nomComplet;
$activePage = 'annuaire';

$urlContact = 'contact_utilisateur.php?id=' . $idDestinataire;
$urlRetour = 'profil_public.php?id=' . $idDestinataire;
$adresseDestinataire = $destinataire->getEmail();
$prefixeSujet = '[GHD-HSP] ';

require __DIR__ . '/../src/traitement/traitement_contact.php';
require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/contact/contactView.php';
require __DIR__ . '/../views/layouts/footer.php';