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
        'specialites' => 'Spécialités'
];

?>

<section class="admin-dashboard">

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
