<?php
session_start();
require_once __DIR__ . '/../src/inclues/authentification.php';
requireLogin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['csrf'])
    || !is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])
    || !in_array($_SESSION['role'], ['etudiant','partenaire'], true)) {
    http_response_code(403);
    exit('Accès refusé.');
}
function retourStructure(string $message): never {
    $_SESSION['info_structure'] = $message;
    header('Location: profil.php#affiliation', true, 303);
    exit;
}
function champStructure(string $cle, int $max): string {
    $valeur = is_string($_POST[$cle] ?? null) ? trim($_POST[$cle]) : '';
    if ($valeur === '' || mb_strlen($valeur) > $max) {
        retourStructure('Vérifie le nom, l’adresse et le site.');
    }
    return $valeur;
}
$nom = champStructure('nom', 150);
$adresse = champStructure('adresse', 255);
$site = champStructure('site', 255);
if (!filter_var($site, FILTER_VALIDATE_URL) || !in_array(parse_url($site, PHP_URL_SCHEME), ['http','https'], true)) {
    retourStructure('Utilise une adresse commençant par https:// ou http://.');
}
$ecole = $_SESSION['role'] === 'etudiant';
$source = $ecole ? 'Etudiant WHERE ref_etablissement IS NULL' : 'Partenaire WHERE ref_entreprise IS NULL';
try {
    $pdo = (new Bdd())->getConnexionBdd();
    $q = $pdo->prepare("INSERT INTO Demande_structure (ref_utilisateur,type_structure,nom,adresse,site_web)
        SELECT ref_utilisateur, ?, ?, ?, ? FROM $source AND ref_utilisateur = ?");
    $q->execute([$ecole ? 'etablissement' : 'entreprise', $nom, $adresse, $site, $_SESSION['utilisateur_id']]);
    retourStructure($q->rowCount() ? 'Demande transmise au gestionnaire.' : 'Vérifie ton rattachement actuel.');
} catch (PDOException $e) {
    retourStructure(($e->errorInfo[1] ?? null) === 1062 ? 'Une demande est déjà en attente.' : 'Envoi impossible. Réessaie plus tard.');
}
