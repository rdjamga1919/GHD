<?php

/*
 * Protection CSRF pour les formulaires d'administration.
 *
 * Un "jeton" secret est créé et gardé en session. Il est ajouté dans chaque
 * formulaire (champ caché). Le traitement vérifie que le jeton reçu est le bon.
 * Un site pirate ne connaît pas ce jeton : il ne peut pas envoyer de formulaire
 * à la place du gestionnaire connecté.
 *
 * session_start() doit être appelé AVANT d'utiliser ces fonctions.
 *
 * (Le "if (!function_exists(...))" évite une erreur si un autre module du projet
 * définit déjà la même fonction.)
 */

// Retourne le jeton de la session (et le crée s'il n'existe pas encore)
if (!function_exists('genererTokenCsrf')) {
    function genererTokenCsrf(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

// À afficher dans chaque formulaire avec : echo champCsrf();
if (!function_exists('champCsrf')) {
    function champCsrf(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . genererTokenCsrf() . '">';
    }
}

// Vérifie le jeton reçu dans le formulaire (à utiliser dans le traitement)
if (!function_exists('verifierTokenCsrf')) {
    function verifierTokenCsrf($tokenRecu): bool
    {
        return !empty($_SESSION['csrf_token'])
            && is_string($tokenRecu)
            && hash_equals($_SESSION['csrf_token'], $tokenRecu);
    }
}