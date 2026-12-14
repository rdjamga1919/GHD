<?php

require_once __DIR__ . '/../../repository/UtilisateurRepository.php';

function creerCompteGestionnaire(array $donnees): int
{
    $valeurs = [];

    foreach (['nom' => 100, 'prenom' => 100, 'email' => 150] as $champ => $maximum) {
        $valeur = $donnees[$champ] ?? null;

        if (!is_string($valeur)) {
            throw new InvalidArgumentException('Renseigne tous les champs.');
        }

        $valeur = trim($valeur);
        $longueur = preg_match_all('/./us', $valeur);

        if ($longueur === false || $longueur === 0 || $longueur > $maximum) {
            throw new InvalidArgumentException('Un champ est vide ou dépasse la longueur autorisée.');
        }

        $valeurs[$champ] = $valeur;
    }

    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Renseigne une adresse e-mail valide.');
    }

    $gestionnaire = new Utilisateur(
        null,
        $valeurs['nom'],
        $valeurs['prenom'],
        $valeurs['email'],
        bin2hex(random_bytes(32)),
        'gestionnaire',
        'actif'
    );

    return (new UtilisateurRepository())->insert($gestionnaire);
}