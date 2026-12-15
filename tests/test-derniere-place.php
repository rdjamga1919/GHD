<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
if ($argc === 1) {
    require_once dirname(__DIR__) . '/src/bdd/Bdd.php';
    $db = (new Bdd())->getConnexionBdd();
    $demo = $db->query("SELECT e.id_evenement,l.id_utilisateur,n.id_utilisateur
        FROM Evenement e JOIN Organiser o ON o.ref_evenement=e.id_evenement
        JOIN Utilisateur a ON a.id_utilisateur=o.ref_utilisateur AND a.email='alex@ghd.example.test'
        JOIN Utilisateur l ON l.email='lina@ghd.example.test'
        JOIN Utilisateur n ON n.email='noa@ghd.example.test'
        WHERE e.titre='[GHD-DEMO] Dernière place'")->fetchAll(PDO::FETCH_NUM);
    if (count($demo) !== 1) { fwrite(STDERR,"Jeu de test absent ou ambigu.\n"); exit(2); }
    $argv = [__FILE__, dirname(__DIR__), ...$demo[0]];
    $argc = count($argv);
    unset($db);
}


if (($argv[1] ?? '') === '--worker') {
    try {
        require $argv[2] . '/src/repository/InscriptionEvenementRepository.php';
        $repository = new InscriptionEvenementRepository();
        echo "pret\n";
        flush();
        echo $repository->inscrire((int) $argv[3], (int) $argv[4]) . PHP_EOL;
        exit(0);
    } catch (Throwable $exception) {
        fwrite(STDERR, "L’inscription a rencontré une erreur. Consulte le journal PHP.\n");
        exit(1);
    }
}

if ($argc !== 5) {
    fwrite(STDERR, "Usage : php test-derniere-place.php RACINE_GHD ID_EVENEMENT ID_ETUDIANT_1 ID_ETUDIANT_2\n");
    exit(2);
}

$racine = realpath($argv[1]);
$ids = array_map(
    static fn (string $valeur) => filter_var($valeur, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]),
    array_slice($argv, 2)
);
if ($racine === false || in_array(false, $ids, true) || $ids[1] === $ids[2]) {
    fwrite(STDERR, "Il faut un chemin valide et deux identifiants de comptes étudiants distincts.\n");
    exit(2);
}
[$idEvenement, $premierEtudiant, $secondEtudiant] = $ids;

$pdo = null;
$processus = [];
$codeSortie = 0;
try {
    require_once $racine . '/src/bdd/Bdd.php';
    $pdo = (new Bdd())->getConnexionBdd();
    $pdo->beginTransaction();

    $req = $pdo->prepare(
        'SELECT nombre_place, date_heure_evenement > NOW() AS futur
         FROM Evenement WHERE id_evenement = ? FOR UPDATE'
    );
    $req->execute([$idEvenement]);
    $evenement = $req->fetch(PDO::FETCH_ASSOC);
    if (!$evenement || (int) $evenement['nombre_place'] !== 1 || !(bool) $evenement['futur']) {
        throw new LogicException('Utilise un événement de test futur dont la capacité est exactement de 1.');
    }

    $compter = $pdo->prepare('SELECT COUNT(*) FROM S_inscrire WHERE ref_evenement = ?');
    $compter->execute([$idEvenement]);
    if ((int) $compter->fetchColumn() !== 0) {
        throw new LogicException('L’événement de test doit être vide au départ.');
    }

    $req = $pdo->prepare("SELECT COUNT(*) FROM Utilisateur WHERE id_utilisateur IN (?, ?) AND statut = 'actif' AND role = 'etudiant'");
    $req->execute([$premierEtudiant, $secondEtudiant]);
    if ((int) $req->fetchColumn() !== 2) {
        throw new LogicException('Les deux identifiants doivent correspondre à des utilisateurs étudiants actifs.');
    }

    foreach ([$premierEtudiant, $secondEtudiant] as $etudiant) {
        $descripteurs = [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
        $ressource = proc_open([PHP_BINARY, __FILE__, '--worker', $racine, (string) $idEvenement, (string) $etudiant], $descripteurs, $flux);
        if (!is_resource($ressource)) {
            throw new LogicException('Impossible de démarrer le processus d’inscription.');
        }
        fclose($flux[0]);
        $processus[] = [$ressource, $flux[1], $flux[2]];
        stream_set_timeout($flux[1], 10);
        if (trim((string) fgets($flux[1])) !== 'pret') {
            throw new LogicException('Le processus d’inscription ne répond pas.');
        }
    }

    // Les deux processus démarrent leur inscription alors que la ligne est verrouillée.
    usleep(200000);
    $pdo->commit();

    $resultats = [];
    foreach ($processus as [$ressource, $sortie]) {
        $resultats[] = trim((string) fgets($sortie));
    }
    $compter->execute([$idEvenement]);
    $inscrits = (int) $compter->fetchColumn();
    printf("Résultats : %s / %s. Inscriptions en base : %d.\n", $resultats[0], $resultats[1], $inscrits);
    sort($resultats);
    if ($resultats !== ['complet', 'ok'] || $inscrits !== 1) {
        throw new LogicException('Le test de concurrence a échoué.');
    }
    echo "Vérifié : une seule inscription prend la dernière place.\n";
} catch (Throwable $exception) {
    if ($pdo !== null && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, ($exception instanceof LogicException
            ? $exception->getMessage()
            : 'Impossible d’exécuter le test. Vérifie la configuration MySQL locale.') . PHP_EOL);
    $codeSortie = 1;
} finally {
    foreach ($processus as [$ressource, $sortie, $erreur]) {
        if (proc_get_status($ressource)['running']) {
            proc_terminate($ressource);
        }
        fclose($sortie);
        fclose($erreur);
        proc_close($ressource);
    }
}

exit($codeSortie);
