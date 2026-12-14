<?php

require_once __DIR__
    . '/../../repository/UtilisateurRepository.php';
require_once __DIR__
    . '/../../repository/PartenaireRepository.php';
require_once __DIR__
    . '/../../repository/EntrepriseRepository.php';

if (!isLoggedIn() || !hasRole('gestionnaire')) {
    http_response_code(403);
    exit('Accès interdit.');
}

$utilisateur = null;
$entreprisePartenaire = null;
$erreur = '';

$libellesRole = [
    'etudiant'     => 'Étudiant',
    'medecin'      => 'Médecin',
    'partenaire'   => 'Partenaire',
    'gestionnaire' => 'Gestionnaire'
];
$libellesStatut = [
    'actif' => 'Actif',
    'en_attente' => 'En attente',
    'bloque' => 'Bloqué'
];

$idUtilisateur = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if ($idUtilisateur === false) {

    http_response_code(400);

    $erreur = 'Identifiant utilisateur invalide.';

} else {

    try {

        $utilisateurRepository =
            new UtilisateurRepository();

        $utilisateur = $utilisateurRepository
            ->findById($idUtilisateur);

        if ($utilisateur === null) {

            http_response_code(404);

            $erreur = 'Utilisateur introuvable.';

        } elseif ($utilisateur->getRole() === 'partenaire') {

            // Entreprise rattachée au partenaire consulté
            $partenaire = (new PartenaireRepository())
                ->findById($idUtilisateur);

            if ($partenaire !== null) {
                $entreprisePartenaire = (new EntrepriseRepository())
                    ->getEntreprise($partenaire->getRefEntreprise());
            }
        }

    } catch (PDOException $exception) {

        http_response_code(503);

        error_log(
            '[GHD][ADMIN-01] Erreur de consultation du compte.'
        );

        $erreur = 'Impossible de récupérer cet utilisateur.';
    }
}
