<?php

session_start();

require_once __DIR__
    . '/../../src/inclues/authentification.php';

requireRole('gestionnaire');

require_once __DIR__
    . '/../../src/traitement/admin/traitementGestionSpecialites.php';

require_once __DIR__
    . '/../../views/layouts/header.php';

require_once __DIR__
    . '/../../views/admin/specialite/ListeSpecialitesView.php';

require_once __DIR__
    . '/../../views/layouts/footer.php';
