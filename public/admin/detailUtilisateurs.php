<?php

session_start();

require_once __DIR__
    . '/../../src/inclues/authentification.php';

requireRole('gestionnaire');

require_once __DIR__
    . '/../../src/traitement/admin/traitementDetailUtilisateur.php';

require_once __DIR__
    . '/../../views/layouts/header.php';

require_once __DIR__
    . '/../../views/admin/utilisateurs/detailUtilisateurView.php';

require_once __DIR__
    . '/../../views/layouts/footer.php';