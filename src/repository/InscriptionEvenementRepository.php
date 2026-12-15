<?php

require_once __DIR__ . '/../bdd/Bdd.php';

/**
 * Inscriptions des utilisateurs aux événements (table S_inscrire).
 *
 * Règles métier gérées ici : un utilisateur ne s'inscrit qu'une fois à un
 * événement, on ne peut pas s'inscrire à un événement passé ou complet.
 * Le contrôle du rôle (ROLES_AUTORISES) et de la connexion est fait par les
 * appelants (traitement_inscription_evenement.php, evenement.php), pas ici.
 *
 * Exemple :
 *
 *     $repo = new InscriptionEvenementRepository();
 *     $resultat = $repo->inscrire(12, 4); // 'ok', 'complet', 'deja_inscrit'...
 */
class InscriptionEvenementRepository
{
    /**
     * Rôles autorisés à s'inscrire à un événement (valeurs de Utilisateur.role).
     *
     * @var string[]
     */
    public const ROLES_AUTORISES = ['etudiant'];

    /** @var PDO Connexion MySQL partagée par toutes les méthodes. */
    private $connexionBdd;

    /**
     * Ouvre la connexion à la base via la classe Bdd.
     *
     * @throws PDOException si la connexion à la base échoue.
     */
    public function __construct()
    {
        $this->connexionBdd = (new Bdd())->getConnexionBdd();
    }

    /**
     * État d'un événement vis-à-vis des inscriptions (places, événement passé).
     *
     * Les valeurs viennent de la vue SQL Vue_evenement_places (créée par les
     * migrations SQL du projet) : la méthode échoue si cette vue n'existe pas
     * dans la base.
     *
     * Le tableau retourné contient les clés :
     * - nombre_place     : capacité totale de l'événement ;
     * - nb_inscrits      : nombre d'inscrits actuels ;
     * - places_restantes : places libres, telles que calculées par la vue ;
     * - passe            : true si l'événement est déjà passé.
     *
     * @param int $idEvenement Identifiant de l'événement (Evenement.id_evenement).
     *
     * @return array<string, int|bool>|null Tableau d'état, ou null si
     *                                      l'événement n'existe pas.
     *
     * @throws PDOException en cas d'erreur SQL (par exemple si la vue
     *                      Vue_evenement_places est absente).
     */
    public function getEtat($idEvenement): ?array
    {
        $sql = "SELECT v.nombre_place, v.passe, v.nb_inscrits, v.places_restantes
                FROM vue_evenement_places v
                JOIN Ghd_evenements e ON e.id_evenement = v.id_evenement
                WHERE v.id_evenement = :idEvenement";
        $req = $this->connexionBdd->prepare($sql);
        $req->bindValue(':idEvenement', $idEvenement, PDO::PARAM_INT);
        $req->execute();
        $result = $req->fetch(PDO::FETCH_ASSOC);
        if (!$result) {
            return null;
        }
        $nombrePlace = (int) $result['nombre_place'];
        $nbInscrits = (int) $result['nb_inscrits'];
        return [
            'nombre_place' => $nombrePlace,
            'nb_inscrits' => $nbInscrits,
            'places_restantes' => (int) $result['places_restantes'],
            'passe' => (bool) $result['passe'],
        ];
    }

    /**
     * Indique si un utilisateur est déjà inscrit à un événement.
     *
     * @param int $idEvenement   Identifiant de l'événement.
     * @param int $idUtilisateur Identifiant de l'utilisateur.
     *
     * @return bool true si une inscription existe, false sinon (y compris si
     *              l'événement ou l'utilisateur n'existe pas).
     *
     * @throws PDOException en cas d'erreur SQL.
     */
    public function estInscrit($idEvenement, $idUtilisateur): bool
    {
        $sql = "SELECT COUNT(*) FROM S_inscrire
                WHERE ref_evenement = :idEvenement AND ref_utilisateur = :idUtilisateur";
        $req = $this->connexionBdd->prepare($sql);
        $req->bindValue(':idEvenement', $idEvenement, PDO::PARAM_INT);
        $req->bindValue(':idUtilisateur', $idUtilisateur, PDO::PARAM_INT);
        $req->execute();
        return (int) $req->fetchColumn() > 0;
    }

    /**
     * Inscrit un utilisateur à un événement, en une transaction.
     *
     * La ligne de l'événement est verrouillée (SELECT ... FOR UPDATE) pendant
     * la vérification : deux inscriptions simultanées ne peuvent donc pas
     * dépasser le nombre de places.
     *
     * Les contrôles sont faits dans cet ordre, le premier qui échoue arrête
     * l'opération (aucune inscription n'est créée, la transaction est annulée) :
     * 1. l'événement existe ;
     * 2. il n'est pas déjà passé ;
     * 3. l'utilisateur n'y est pas déjà inscrit ;
     * 4. il reste au moins une place.
     *
     * Valeurs retournées :
     * - 'ok'           : inscription enregistrée ;
     * - 'introuvable'  : l'événement n'existe pas ;
     * - 'passe'        : l'événement est déjà passé ;
     * - 'deja_inscrit' : l'utilisateur est déjà inscrit (y compris si deux
     *                    requêtes identiques arrivent en même temps : la clé
     *                    primaire de S_inscrire refuse le doublon, erreur MySQL 1062) ;
     * - 'complet'      : toutes les places sont prises.
     *
     * Cette méthode ne vérifie ni le rôle ni la connexion de l'utilisateur.
     *
     * @param int $idEvenement   Identifiant de l'événement.
     * @param int $idUtilisateur Identifiant de l'utilisateur à inscrire.
     *
     * @return string L'un des codes ci-dessus : 'ok', 'introuvable', 'passe',
     *                'deja_inscrit' ou 'complet'.
     *
     * @throws PDOException pour toute erreur SQL autre qu'un doublon
     *                      d'inscription (la transaction est annulée avant).
     */
    public function inscrire($idEvenement, $idUtilisateur): string
    {
        $this->connexionBdd->beginTransaction();

        try {
            $sql = "SELECT nombre_place, (date_heure_evenement <= NOW()) AS passe
                    FROM Evenement
                    WHERE id_evenement = :idEvenement AND archive_le IS NULL
                    FOR UPDATE";
            $req = $this->connexionBdd->prepare($sql);
            $req->bindValue(':idEvenement', $idEvenement, PDO::PARAM_INT);
            $req->execute();
            $evenement = $req->fetch(PDO::FETCH_ASSOC);

            if (!$evenement) {
                $this->connexionBdd->rollBack();
                return 'introuvable';
            }

            if ((bool) $evenement['passe']) {
                $this->connexionBdd->rollBack();
                return 'passe';
            }

            if ($this->estInscrit($idEvenement, $idUtilisateur)) {
                $this->connexionBdd->rollBack();
                return 'deja_inscrit';
            }

            $sql = "SELECT COUNT(*) FROM S_inscrire WHERE ref_evenement = :idEvenement";
            $req = $this->connexionBdd->prepare($sql);
            $req->bindValue(':idEvenement', $idEvenement, PDO::PARAM_INT);
            $req->execute();
            $nbInscrits = (int) $req->fetchColumn();

            if ($nbInscrits >= (int) $evenement['nombre_place']) {
                $this->connexionBdd->rollBack();
                return 'complet';
            }

            $sql = "INSERT INTO S_inscrire (ref_evenement, ref_utilisateur)
                    VALUES (:idEvenement, :idUtilisateur)";
            $req = $this->connexionBdd->prepare($sql);
            $req->bindValue(':idEvenement', $idEvenement, PDO::PARAM_INT);
            $req->bindValue(':idUtilisateur', $idUtilisateur, PDO::PARAM_INT);
            $req->execute();

            $this->connexionBdd->commit();
            return 'ok';
        } catch (PDOException $e) {
            if ($this->connexionBdd->inTransaction()) {
                $this->connexionBdd->rollBack();
            }
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                return 'deja_inscrit';
            }
            throw $e;
        }
    }

    /**
     * Supprime l'inscription d'un utilisateur à un événement.
     *
     * Aucun contrôle sur la date : la désinscription reste possible même si
     * l'événement est passé.
     *
     * @param int $idEvenement   Identifiant de l'événement.
     * @param int $idUtilisateur Identifiant de l'utilisateur.
     *
     * @return bool true si une inscription a été supprimée, false si
     *              l'utilisateur n'était pas inscrit.
     *
     * @throws PDOException en cas d'erreur SQL.
     */
    public function desinscrire($idEvenement, $idUtilisateur): bool
    {
        $sql = "DELETE FROM S_inscrire
                WHERE ref_evenement = :idEvenement AND ref_utilisateur = :idUtilisateur";
        $req = $this->connexionBdd->prepare($sql);
        $req->bindValue(':idEvenement', $idEvenement, PDO::PARAM_INT);
        $req->bindValue(':idUtilisateur', $idUtilisateur, PDO::PARAM_INT);
        $req->execute();
        return $req->rowCount() > 0;
    }

    /**
     * Participants d'un événement, limités aux informations utiles à sa gestion
     * (identité, email, formation et établissement pour les étudiants).
     *
     * Chaque ligne contient : id_utilisateur, nom, prenom, email, role,
     * formation et nom_etablissement (ces deux derniers valent null si le
     * participant n'est pas étudiant). Tri par nom, prénom, puis identifiant.
     *
     * @param int $idEvenement Identifiant de l'événement.
     *
     * @return array<int, array<string, mixed>> Liste des participants (vide
     *                                          si personne n'est inscrit).
     *
     * @throws PDOException en cas d'erreur SQL.
     */
    public function getParticipants($idEvenement): array
    {
        $sql = "SELECT u.id_utilisateur, u.nom, u.prenom, u.email, u.role,
                       et.formation, eta.nom_etablissement
                FROM S_inscrire s
                INNER JOIN Utilisateur u ON u.id_utilisateur = s.ref_utilisateur
                LEFT JOIN Etudiant et ON et.ref_utilisateur = u.id_utilisateur
                LEFT JOIN Etablissement eta ON eta.id_etablissement = et.ref_etablissement
                WHERE s.ref_evenement = :idEvenement
                ORDER BY u.nom, u.prenom, u.id_utilisateur";
        $req = $this->connexionBdd->prepare($sql);
        $req->bindValue(':idEvenement', $idEvenement, PDO::PARAM_INT);
        $req->execute();
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }
}