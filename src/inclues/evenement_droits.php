<?php

require_once __DIR__ . '/authentification.php';

const ROLES_ORGANISATEURS = ['medecin', 'partenaire'];

function peutCreerEvenement(): bool
{
    return isLoggedIn()
        && in_array($_SESSION['role'] ?? '', ['etudiant', 'medecin', 'partenaire'], true);
}

function peutGererEvenement(array $organisateurs): bool
{
    if (!isLoggedIn() || !in_array($_SESSION['role'] ?? '', ROLES_ORGANISATEURS, true)) {
        return false;
    }

    $idUtilisateur = (int) $_SESSION['utilisateur_id'];

    foreach ($organisateurs as $organisateur) {
        if ((int) $organisateur['id_utilisateur'] === $idUtilisateur) {
            return true;
        }
    }

    return false;
}