<?php

$cartesComptes = [
        'utilisateurs' => 'Comptes utilisateurs',
        'utilisateurs_actifs' => 'Comptes actifs',
        'a_valider' => 'Inscriptions en attente',
        'utilisateurs_bloques' => 'Comptes bloqués'
];

$cartesRoles = [
        'etudiants' => 'Étudiants',
        'medecins' => 'Médecins',
        'partenaires' => 'Partenaires',
        'gestionnaires' => 'Gestionnaires'
];

$cartesReseau = [
        'evenements' => 'Événements',
        'publications' => 'Publications du forum',
        'hopitaux' => 'Hôpitaux',
        'specialites' => 'Spécialités',
        'entreprises' => 'Entreprises',
        'etablissements' => 'Établissements'
];

?>

<section class="admin-dashboard">
    <a class="btn" href="demandes.php">Demandes de structures</a>

    <nav class="cluster" aria-label="Gestion des contenus">
        <a class="btn" href="gestion_offres.php">Gérer les offres</a>
        <a class="btn" href="gestion_evenements.php">Gérer les événements</a>
        <a class="btn" href="gestion_forum.php">Modérer le forum</a>
    </nav>

    <!-- En-tête -->

    <div class="split admin-dashboard-heading">

        <div>

            <h1 class="page-title">
                Tableau de bord
            </h1>

            <p>
                Vue générale du réseau hospitalo-universitaire.
            </p>

        </div>

        <?php foreach ($accesRapides as $acces): ?>

            <a class="btn"
               href="<?= htmlspecialchars($acces['url']) ?>">

                <?= htmlspecialchars($acces['libelle']) ?>

            </a>

        <?php endforeach; ?>

    </div>


    <!-- Statistiques -->

    <?php if ($erreurStatistiques !== null
            || $statistiques === null): ?>

        <div class="alert alert-error">

            <?= htmlspecialchars(
                    $erreurStatistiques
                    ?? 'Statistiques indisponibles.'
            ) ?>

        </div>

    <?php else: ?>

        <!-- État des comptes -->

        <section class="admin-dashboard-section">

            <h2 class="card-title">
                Gestion des comptes
            </h2>

            <div class="stats-grid">

                <?php foreach ($cartesComptes as $cle => $libelle): ?>

                    <div class="stat-card stat-card--<?= $cle ?>">

                        <span class="stat-label">
                            <?= htmlspecialchars($libelle) ?>
                        </span>

                        <span class="stat-value">
                            <?= (int) ($statistiques[$cle] ?? 0) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- Répartition des utilisateurs -->

        <section class="admin-dashboard-section">

            <h2 class="card-title">
                Répartition des utilisateurs
            </h2>

            <div class="stats-grid">

                <?php foreach ($cartesRoles as $cle => $libelle): ?>

                    <div class="stat-card">

                        <span class="stat-label">
                            <?= htmlspecialchars($libelle) ?>
                        </span>

                        <span class="stat-value">
                            <?= (int) ($statistiques[$cle] ?? 0) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>


        <!-- Activité du réseau -->

        <section class="admin-dashboard-section">

            <h2 class="card-title">
                Activité et référentiels du réseau
            </h2>

            <div class="stats-grid">

                <?php foreach ($cartesReseau as $cle => $libelle): ?>

                    <div class="stat-card">

                        <span class="stat-label">
                            <?= htmlspecialchars($libelle) ?>
                        </span>

                        <span class="stat-value">
                            <?= (int) ($statistiques[$cle] ?? 0) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

    <?php endif; ?>


    <section class="admin-dashboard-section" id="referentiels-admin">
        <h2 class="card-title">Entreprises et établissements</h2>

        <?php foreach (array_merge($succesEntreprise, [$succesEtablissement]) as $message): ?>
            <?php if ($message !== ''): ?>
                <p class="alert alert-success" role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
        <?php endforeach; ?>

        <div class="admin-referentiels">
            <details class="card"<?= $ouvrirEntreprise ? ' open' : '' ?>>
                <summary>Ajouter une entreprise</summary>
                <?php foreach ($erreursEntreprise as $message): ?>
                    <p class="alert alert-error" role="alert"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
                <?php if ($entrepriseExistante !== null): ?>
                    <p><a href="../entreprise.php?id=<?= (int) $entrepriseExistante['id'] ?>">Voir l’entreprise existante</a></p>
                <?php endif; ?>
                <?php
                $formAction = '../../src/traitement/traitement_entreprise.php';
                $formCsrf = $_SESSION['csrf'];
                $formValeurs = $valeursEntreprise;
                $formRetour = 'admin_dashboard';
                $formPrefix = 'admin_entreprise';
                require __DIR__ . '/../entreprises/formulaireEntreprise.php';
                ?>
            </details>

            <details class="card"<?= $ouvrirEtablissement ? ' open' : '' ?>>
                <summary>Ajouter un établissement</summary>
                <?php foreach ($erreursEtablissement as $message): ?>
                    <p class="alert alert-error" role="alert"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
                <?php
                $formAction = '../../src/traitement/traitement_etablissement.php';
                $formCsrf = $_SESSION['csrf'];
                $formValeurs = $ancienEtablissement;
                $formRetour = 'admin_dashboard';
                $formPrefix = 'admin_etablissement';
                require __DIR__ . '/../etablissements/formulaireEtablissement.php';
                ?>
            </details>
        </div>
    </section>

    <!-- Référentiels médicaux -->

    <section class="admin-dashboard-section">

        <h2 class="card-title">
            Référentiels médicaux
        </h2>

        <p>
            Consultez les hôpitaux et les spécialités
            enregistrés dans le réseau.
        </p>

        <div class="admin-referentiels">

            <?php require __DIR__
                    . '/hopital/ListeHopitauxView.php'; ?>

            <?php require __DIR__
                    . '/specialite/ListeSpecialitesView.php'; ?>

        </div>

    </section>

</section>
