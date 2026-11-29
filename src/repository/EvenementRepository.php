<?php

require_once __DIR__ . '/../bdd/Bdd.php';
require_once __DIR__ . '/../modele/Evenement.php';

class EvenementRepository
{
    private $connexionBdd;

    public function __construct()
    {
        $this->connexionBdd = (new Bdd())->getConnexionBdd();
    }

    public function getNbEvenement(): int
    {
        $sql = "SELECT COUNT(*) FROM Evenement";
        $req = $this->connexionBdd->query($sql);
        return $req->fetchColumn();
    }

    public function getEvenement(int $idEvenement)
    {
        $sql = "SELECT * FROM Evenement WHERE id_evenement = :idEvenement";
        $req = $this->connexionBdd->prepare($sql);
        $req->bindValue(':idEvenement', $idEvenement, PDO::PARAM_INT);
        $req->execute();
        $result = $req->fetch();
        if (!$result) {
            return null;
        }
        return new Evenement($result["id_evenement"], $result["date_heure_evenement"], $result["element_requis"], $result["nombre_place"], $result["type_evenement"], $result["adresse_lieu"], $result["description"], $result["titre"]);
    }

    public function getAllEvenement(): array
    {
        $sql = "SELECT * FROM Evenement";
        $req = $this->connexionBdd->prepare($sql);
        $req->execute();
        $results = $req->fetchAll();
        $tabEvenement = [];
        foreach ($results as $result) {
            $tabEvenement[] = new Evenement($result["id_evenement"], $result["date_heure_evenement"], $result["element_requis"], $result["nombre_place"], $result["type_evenement"], $result["adresse_lieu"], $result["description"], $result["titre"]);
        }
        return $tabEvenement;
    }

    public function ajouterEvenement(Evenement $evenement): void
    {
        $sql = "INSERT INTO Evenement (titre, description, type_evenement, adresse_lieu, element_requis, nombre_place, date_heure_evenement)
                VALUES (:titre, :description, :type_evenement, :adresse_lieu, :element_requis, :nombre_place, :date_heure_evenement)";
        $req = $this->connexionBdd->prepare($sql);
        $req->bindValue(':titre', $evenement->getTitre());
        $req->bindValue(':description', $evenement->getDescription());
        $req->bindValue(':type_evenement', $evenement->getTypeEvenement());
        $req->bindValue(':adresse_lieu', $evenement->getAdresseLieu());
        $req->bindValue(':element_requis', $evenement->getElementRequis());
        $req->bindValue(':nombre_place', $evenement->getNombrePlace());
        $req->bindValue(':date_heure_evenement', $evenement->getDateHeureEvenement());
        $req->execute();
    }

    /**
     * Crée un événement et associe son créateur
     * comme organisateur.
     *
     * Les deux insertions sont effectuées dans
     * une seule transaction.
     *
     * @return int Identifiant de l'événement créé
     */
    public function ajouterEvenementAvecOrganisateur(Evenement $evenement, int $idUtilisateur): int
    {
        if ($idUtilisateur <= 0) {
            throw new InvalidArgumentException(
                'Identifiant utilisateur invalide.'
            );
        }

        $this->connexionBdd->beginTransaction();

        try {
            // 1. Enregistrer l'événement
            // On réutilise ta méthode existante.
            $this->ajouterEvenement($evenement);

            // 2. Récupérer son ID généré par MySQL
            $idEvenement = (int) $this->connexionBdd->lastInsertId();

            if ($idEvenement <= 0) {
                throw new RuntimeException(
                    "Impossible de récupérer l'identifiant de l'événement."
                );
            }

            // 3. Associer l'utilisateur à l'événement
            $sql = "INSERT INTO Organiser
                    (ref_evenement, ref_utilisateur)
                VALUES
                    (:idEvenement, :idUtilisateur)";

            $req = $this->connexionBdd->prepare($sql);
            $req->bindValue(
                ':idEvenement',
                $idEvenement,
                PDO::PARAM_INT
            );
            $req->bindValue(
                ':idUtilisateur',
                $idUtilisateur,
                PDO::PARAM_INT
            );
            $req->execute();

            // 4. Valider les deux insertions
            $this->connexionBdd->commit();

            return $idEvenement;

        } catch (Throwable $e) {
            // Si une insertion échoue, annuler l'ensemble.
            if ($this->connexionBdd->inTransaction()) {
                $this->connexionBdd->rollBack();
            }

            throw $e;
        }
    }


    public function modifierEvenement(Evenement $evenement): void
    {
        $sql = "UPDATE Evenement
                SET titre = :titre, description = :description, type_evenement = :type_evenement, adresse_lieu = :adresse_lieu, element_requis = :element_requis, nombre_place = :nombre_place, date_heure_evenement = :date_heure_evenement
                WHERE id_evenement = :id_evenement";
        $req = $this->connexionBdd->prepare($sql);
        $req->bindValue(':id_evenement', $evenement->getIdEvenement(), PDO::PARAM_INT);
        $req->bindValue(':titre', $evenement->getTitre());
        $req->bindValue(':description', $evenement->getDescription());
        $req->bindValue(':type_evenement', $evenement->getTypeEvenement());
        $req->bindValue(':adresse_lieu', $evenement->getAdresseLieu());
        $req->bindValue(':element_requis', $evenement->getElementRequis());
        $req->bindValue(':nombre_place', $evenement->getNombrePlace());
        $req->bindValue(':date_heure_evenement', $evenement->getDateHeureEvenement());
        $req->execute();
    }

    public function supprimerEvenement($idEvenement): void
    {
        $sql = "DELETE FROM Evenement WHERE id_evenement = :idEvenement";
        $req = $this->connexionBdd->prepare($sql);
        $req->bindValue(':idEvenement', $idEvenement, PDO::PARAM_INT);
        $req->execute();
    }

    public function getEvenementsAvecDetails(): array
    {
        $sql = "SELECT e.id_evenement, e.titre, e.description, e.type_evenement,
                       e.adresse_lieu, e.nombre_place, e.date_heure_evenement,
                       (SELECT COUNT(*) FROM S_inscrire si
                         WHERE si.ref_evenement = e.id_evenement) AS nb_inscrits,
                       GROUP_CONCAT(DISTINCT CONCAT(u.prenom, ' ', u.nom) SEPARATOR ', ') AS organisateurs
                FROM Evenement e
                LEFT JOIN Organiser o ON o.ref_evenement = e.id_evenement
                LEFT JOIN Utilisateur u ON u.id_utilisateur = o.ref_utilisateur
                GROUP BY e.id_evenement, e.date_heure_evenement
                ORDER BY e.date_heure_evenement ASC";
        return $this->connexionBdd->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Détail d'un événement (null si inexistant) avec le nombre d'inscrits.
     */
    public function getEvenementDetail(int $idEvenement): ?array
    {
        $sql = "SELECT e.*,
                       (SELECT COUNT(*) FROM S_inscrire si
                         WHERE si.ref_evenement = e.id_evenement) AS nb_inscrits
                FROM Evenement e
                WHERE e.id_evenement = :idEvenement";
        $req = $this->connexionBdd->prepare($sql);
        $req->bindValue(':idEvenement', $idEvenement, PDO::PARAM_INT);
        $req->execute();
        $result = $req->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    /**
     * Organisateurs d'un événement (tableau vide si aucun).
     */
    public function getOrganisateurs(int $idEvenement): array
    {
        $sql = "SELECT u.id_utilisateur, u.nom, u.prenom, u.role
                FROM Organiser o
                INNER JOIN Utilisateur u ON u.id_utilisateur = o.ref_utilisateur
                WHERE o.ref_evenement = :idEvenement
                ORDER BY u.nom, u.prenom";
        $req = $this->connexionBdd->prepare($sql);
        $req->bindValue(':idEvenement', $idEvenement, PDO::PARAM_INT);
        $req->execute();
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Vrai si l'utilisateur figure parmi les organisateurs de l'événement.
     */
    public function estOrganisateur(int $idEvenement, int $idUtilisateur): bool
    {
        $sql = "SELECT COUNT(*) FROM Organiser
                WHERE ref_evenement = :idEvenement AND ref_utilisateur = :idUtilisateur";
        $req = $this->connexionBdd->prepare($sql);
        $req->bindValue(':idEvenement', $idEvenement, PDO::PARAM_INT);
        $req->bindValue(':idUtilisateur', $idUtilisateur, PDO::PARAM_INT);
        $req->execute();
        return (int) $req->fetchColumn() > 0;
    }
}