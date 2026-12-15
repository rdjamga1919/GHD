<?php
session_start();

require_once __DIR__ . '/../src/inclues/authentification.php';
require_once __DIR__ . '/../src/repository/UtilisateurRepository.php';

requireLogin();

// Récupérer tous les utilisateurs
$repo = new UtilisateurRepository();
$utilisateurs = $repo->findAll();

// Récupérer les critères de recherche
$recherche = trim($_GET['recherche'] ?? '');
$role = $_GET['role'] ?? '';

// Filtrer les utilisateurs
$resultats = [];
$domaines = (new Bdd())->getConnexionBdd()->query(
        'SELECT m.ref_utilisateur,s.libelle_specialite
     FROM Medecin m JOIN Posseder p ON p.ref_medecin=m.id_medecin
     JOIN Specialite s ON s.id_specialite=p.ref_specialite ORDER BY s.libelle_specialite'
)->fetchAll(PDO::FETCH_GROUP | PDO::FETCH_COLUMN);

foreach ($utilisateurs as $utilisateur) {

    // Ne pas afficher les comptes non validés
    if (!$utilisateur->estActif()) {
        continue;
    }

    // Afficher uniquement les trois rôles de l'annuaire
    if (!in_array($utilisateur->getRole(), ['etudiant', 'medecin', 'partenaire'], true)) {
        continue;
    }

    // Filtrer par rôle
    if ($role !== '' && $utilisateur->getRole() !== $role) {
        continue;
    }

    // Rechercher dans le nom et le prénom
    $nomComplet = $utilisateur->getNom() . ' ' . $utilisateur->getPrenom();

    if ($recherche !== '' && mb_stripos($nomComplet.' '.implode(' ', $domaines[$utilisateur->getIdUtilisateur()]??[]), $recherche) === false) {
        continue;
    }

    $resultats[] = $utilisateur;
}

?>
<?php require __DIR__ . '/../views/layouts/header.php'; ?>

    <h1 class="page-title">Annuaire GHD</h1>
    <p>Retrouvez les membres du réseau hospitalo-universitaire.</p>

    <div class="cluster space-before-md">
        <a href="entreprise.php" class="btn">Voir les entreprises</a>
        <a href="etablissement.php" class="btn btn-secondary">Voir les établissements</a>
    </div>

    <div class="card">
        <form method="GET" action="annuaire.php">
            <input
                    type="text"
                    name="recherche"
                    class="form-control"
                    placeholder="Nom, prénom ou spécialité"
                    value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>"
            >

            <select name="role" class="form-control">
                <option value="">Tous les profils</option>
                <option value="etudiant" <?= $role === 'etudiant' ? 'selected' : '' ?>>Étudiants</option>
                <option value="medecin" <?= $role === 'medecin' ? 'selected' : '' ?>>Médecins</option>
                <option value="partenaire" <?= $role === 'partenaire' ? 'selected' : '' ?>>Partenaires</option>
            </select>

            <button type="submit" class="btn">Rechercher</button>
            <a href="annuaire.php" class="btn btn-secondary">Réinitialiser</a>
        </form>
    </div>

    <p class="results-count"><?= count($resultats) ?> résultat(s)</p>

<?php //if (empty($resultats)): ?>
    <!--    <p>Aucun utilisateur trouvé.</p>-->
<?php //else: ?>
    <!--    <div class="grid-2">-->
    <!--        --><?php //foreach ($resultats as $utilisateur): ?>
    <!--            --><?php
//            $id = (int) $utilisateur->getIdUtilisateur();
//            $nomComplet = $utilisateur->getPrenom() . ' ' . $utilisateur->getNom();
//            $roleProfil = $utilisateur->getRole();
//            ?>
    <!--            <a class="card annuaire-carte" href="profil_public.php?id=--><?php //= $id ?><!--">-->
    <!--                <strong class="card-title">-->
    <!--                    --><?php //= htmlspecialchars($nomComplet, ENT_QUOTES, 'UTF-8') ?>
    <!--                </strong>-->
    <!--                <span class="tag tag----><?php //= htmlspecialchars($roleProfil, ENT_QUOTES, 'UTF-8') ?><!--">-->
    <!--                    --><?php //= htmlspecialchars(ucfirst($roleProfil), ENT_QUOTES, 'UTF-8') ?>
    <!--                </span>-->
    <!--            </a>-->
    <!--        --><?php //endforeach; ?>
    <!--    </div>-->
<?php //endif; ?>
    <div class="table-wrap">
        <table class="table">
            <thead>
            <tr>
                <th scope="col">Nom</th>
                <th scope="col">Prénom</th>
                <th scope="col">Rôle</th>
                <th scope="col">Spécialités</th>
            </tr>
            </thead>

            <tbody>
            <?php foreach ($resultats as $utilisateur): ?>
                <?php
                $id = (int) $utilisateur->getIdUtilisateur();
                $roleProfil = $utilisateur->getRole();
                ?>
                <tr class="annuaire-ligne">
                    <td>
                        <a class="annuaire-nom" href="profil_public.php?id=<?= $id ?>">
                            <?= htmlspecialchars($utilisateur->getNom(), ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </td>
                    <td>
                        <?= htmlspecialchars($utilisateur->getPrenom(), ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td>
    <span class="tag tag--<?= htmlspecialchars($roleProfil, ENT_QUOTES, 'UTF-8') ?>">
        <?= htmlspecialchars(ucfirst($roleProfil), ENT_QUOTES, 'UTF-8') ?>
    </span>
                    </td>
                    <td>
                        <?php if (!empty($domaines[$id])): ?>
                            <div class="annuaire-specialites">
                                <?php foreach ($domaines[$id] as $specialite): ?>
                                    <span class="tag tag--specialite">
                    <?= htmlspecialchars($specialite, ENT_QUOTES, 'UTF-8') ?>
                </span>
                                <?php endforeach; ?>
                            </div>
                        <?php elseif ($roleProfil === 'medecin'): ?>
                            <span>Aucune spécialité renseignée</span>
                        <?php else: ?>
                            <span aria-label="Sans objet">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if ($resultats === []): ?>
                <tr>
                    <td colspan="3">Aucun utilisateur trouvé.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <p class="space-before-lg">
        <a href="profil.php" class="btn btn-secondary">Retour à mon profil</a>
    </p>

<?php require __DIR__ . '/../views/layouts/footer.php'; ?>