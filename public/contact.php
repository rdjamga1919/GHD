<?php

session_start();

require_once __DIR__ . '/../src/inclues/authentification.php';

requireLogin();

$pageTitle = "Contacter l’assistance";
$activePage = 'contact';
$urlContact = 'contact.php';
$urlRetour = 'a_propos.php';
$prefixeSujet = '[Assistance GHD-HSP] ';

$fichierConfig = __DIR__ . '/../src/config/Mail.php';
$configMail = is_file($fichierConfig) ? require $fichierConfig : [];
$adresseDestinataire = $configMail['support_address'] ?? '';

require __DIR__ . '/../src/traitement/traitement_contact.php';
require __DIR__ . '/../views/layouts/header.php';
require __DIR__ . '/../views/contact/contactView.php';
require __DIR__ . '/../views/layouts/footer.php';