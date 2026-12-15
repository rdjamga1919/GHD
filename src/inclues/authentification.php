<?php

require_once __DIR__ . '/../repository/UtilisateurRepository.php';

function isLoggedIn(): bool
{
    if (!isset($_SESSION['utilisateur_id'])) {
        return false;
    }

    try {

        $repository = new UtilisateurRepository();

        $utilisateur = $repository->findById(
            (int) $_SESSION['utilisateur_id']
        );

        if (
            $utilisateur === null
            || !$utilisateur->estActif()
        ) {
            unset(
                $_SESSION['utilisateur_id'],
                $_SESSION['role']
            );

            session_regenerate_id(true);

            return false;
        }

        $_SESSION['role'] = $utilisateur->getRole();

        return true;

    } catch (PDOException $exception) {

        error_log('[GHD][authentification] Erreur BDD.');

        http_response_code(503);
        exit('Service momentanément indisponible.');
    }
}

function isAdmin(): bool
{
    return hasRole('gestionnaire');
}

function hasRole(string $role): bool
{
    return isLoggedIn()
        && ($_SESSION['role'] ?? null) === $role;
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: /GHD/public/connexion.php');
        exit;
    }
}

function requireRole(string $role): void
{
    requireLogin();

    if (($_SESSION['role'] ?? null) !== $role) {
        http_response_code(403);
        exit('Accès refusé.');
    }
}