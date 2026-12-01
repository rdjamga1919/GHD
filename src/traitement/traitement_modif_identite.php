<?php

// Traitement commun du formulaire « Informations personnelles » (nom, prénom, e-mail)
// des trois rôles : étudiant, médecin et partenaire.
// Ce fichier ne contient que des constantes et une fonction : il peut être inclus sans effet de bord.
// Le SQL reste uniquement dans UtilisateurRepository (aucune requête dupliquée par rôle).

require_once __DIR__ . '/../repository/UtilisateurRepository.php';

// Longueurs maximales : à garder inférieures ou égales à celles des colonnes de la table Utilisateur
const IDENTITE_NOM_MAX = 50;
const IDENTITE_PRENOM_MAX = 50;
const IDENTITE_EMAIL_MAX = 100;

// Nom ou prénom : lettres (accents compris), espaces, apostrophes, tirets et points
const IDENTITE_MOTIF_NOM = '/^\p{L}[\p{L}\p{M} \'’.\-]*$/u';

/**
 * Modifie le nom, le prénom et l'e-mail de l'utilisateur CONNECTÉ.
 *
 * L'identifiant vient toujours de la session (jamais du formulaire).
 * Changer d'adresse e-mail (identifiant de connexion) exige le mot de passe actuel.
 *
 * @param int   $idUtilisateur Identifiant de l'utilisateur de la session.
 * @param array $donnees       Données du formulaire ($_POST).
 *
 * @return array Message flash [type, texte] avec type = 'succes' ou 'erreur'.
 */
function modifierInformationsPersonnelles(int $idUtilisateur, array $donnees): array
{
    // 1. Protection CSRF
    $jetonSession = $_SESSION['csrf'] ?? '';
    $jetonFormulaire = is_string($donnees['csrf'] ?? null) ? $donnees['csrf'] : '';
    if (!is_string($jetonSession) || $jetonSession === '' || !hash_equals($jetonSession, $jetonFormulaire)) {
        return ['erreur', 'Requête invalide, veuillez réessayer.'];
    }

    // 2. Lecture et validation des champs
    $nom = is_string($donnees['nom'] ?? null) ? trim($donnees['nom']) : '';
    $prenom = is_string($donnees['prenom'] ?? null) ? trim($donnees['prenom']) : '';
    $email = is_string($donnees['email'] ?? null) ? trim($donnees['email']) : '';
    $motDePasse = is_string($donnees['mot_de_passe_actuel'] ?? null) ? $donnees['mot_de_passe_actuel'] : '';

    $champs = [
        ['nom', $nom, IDENTITE_NOM_MAX, 'Le nom'],
        ['prénom', $prenom, IDENTITE_PRENOM_MAX, 'Le prénom'],
    ];
    foreach ($champs as [$libelle, $valeur, $max, $sujet]) {
        if ($valeur === '') {
            return ['erreur', $sujet . ' est obligatoire.'];
        }
        if (mb_strlen($valeur) > $max) {
            return ['erreur', $sujet . ' ne doit pas dépasser ' . $max . ' caractères.'];
        }
        if (!preg_match(IDENTITE_MOTIF_NOM, $valeur)) {
            return ['erreur', $sujet . ' contient des caractères non autorisés.'];
        }
    }

    if ($email === '' || mb_strlen($email) > IDENTITE_EMAIL_MAX || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['erreur', "L'adresse e-mail n'est pas valide."];
    }

    // 3. Enregistrement
    try {
        $repo = new UtilisateurRepository();
        $utilisateur = $repo->findById($idUtilisateur);
        if ($utilisateur === null) {
            return ['erreur', 'Compte introuvable.'];
        }

        $emailModifie = ($email !== $utilisateur->getEmail());
        if ($nom === $utilisateur->getNom() && $prenom === $utilisateur->getPrenom() && !$emailModifie) {
            return ['succes', 'Aucune modification à enregistrer.'];
        }

        if ($emailModifie) {
            // L'e-mail sert à se connecter : on exige le mot de passe actuel avant tout changement
            if ($motDePasse === '') {
                return ['erreur', "Pour changer d'adresse e-mail, saisissez votre mot de passe actuel."];
            }
            if (!password_verify($motDePasse, $utilisateur->getMotDePasse())) {
                return ['erreur', 'Mot de passe actuel incorrect.'];
            }
            if ($repo->emailExistePourAutreUtilisateur($email, $idUtilisateur)) {
                return ['erreur', 'Cette adresse e-mail est déjà utilisée.'];
            }
        }

        $utilisateur->setNom($nom);
        $utilisateur->setPrenom($prenom);
        $utilisateur->setEmail($email);
        $repo->modifierUtilisateur($utilisateur);

        return ['succes', 'Vos informations personnelles ont été mises à jour.'];

    } catch (PDOException $e) {
        // Deux demandes simultanées : la contrainte d'unicité de l'e-mail refuse la seconde
        if ($e->getCode() === '23000') {
            return ['erreur', 'Cette adresse e-mail est déjà utilisée.'];
        }
        error_log('Erreur modification informations personnelles : ' . $e->getMessage());
        return ['erreur', "Une erreur est survenue : aucune modification n'a été enregistrée."];
    } catch (Throwable $e) {
        error_log('Erreur modification informations personnelles : ' . $e->getMessage());
        return ['erreur', "Une erreur est survenue : aucune modification n'a été enregistrée."];
    }
}
