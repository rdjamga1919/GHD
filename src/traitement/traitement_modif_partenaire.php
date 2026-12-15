<?php

require_once __DIR__ . '/../repository/PartenaireRepository.php';
require_once __DIR__ . '/../repository/EntrepriseRepository.php';

$repo = new PartenaireRepository();
$repoEntreprise = new EntrepriseRepository();

// Récupérer le partenaire connecté
$partenaire = $repo->findById((int) $_SESSION['utilisateur_id']);

if ($partenaire === null) {
    http_response_code(404);
    exit("Profil partenaire introuvable.");
}

$entreprises = $repoEntreprise->getAllEntreprises();
$entrepriseActuelle = $partenaire->getRefEntreprise() === null
    ? null
    : $repoEntreprise->findById($partenaire->getRefEntreprise());
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $jeton = $_POST['csrf'] ?? null;
    if (!is_string($jeton) || !hash_equals($_SESSION['csrf'], $jeton)) {
        http_response_code(403);
        exit('Requête invalide.');
    }

    try {
        if (($_POST['action'] ?? '') === 'demander_rattachement') {
            $idEntreprise = filter_var($_POST['ref_entreprise'] ?? null, FILTER_VALIDATE_INT);
            if (!$idEntreprise || $idEntreprise < 1) {
                throw new DomainException('Choisis une entreprise existante.');
            }
            $repo->demanderRattachement((int) $_SESSION['utilisateur_id'], $idEntreprise);
            $_SESSION['flash'] = ['succes', 'Demande envoyée au gestionnaire.'];
        } else {
            $poste = is_string($_POST['poste'] ?? null) ? trim($_POST['poste']) : '';
            if ($poste === '' || mb_strlen($poste) > 100) {
                throw new DomainException('Indique un poste de 100 caractères maximum.');
            }
            $partenaire->setPoste($poste);
            $repo->update($partenaire);
            $_SESSION['flash'] = ['succes', 'Profil modifié avec succès.'];
        }
    } catch (DomainException $exception) {
        $_SESSION['flash'] = ['erreur', $exception->getMessage()];
    } catch (PDOException $exception) {
        error_log('[GHD][Partenaire] Mise à jour du profil impossible.');
        $_SESSION['flash'] = ['erreur', 'Modification momentanément indisponible.'];
    }

    header('Location: modifier_profil.php', true, 303);
    exit;
}

$demandeRattachement = $repo->derniereDemandeRattachement((int) $_SESSION['utilisateur_id']);
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
