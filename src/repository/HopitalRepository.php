<?php

require_once __DIR__ . '/../bdd/Bdd.php';
require_once __DIR__ . '/../modele/Hopital.php';

class HopitalRepository
{
    private $connexionBdd;

    public function __construct()
    {
        $this->connexionBdd = (new Bdd())->getConnexionBdd();
    }

    /**
     * Récupérer tous les hôpitaux
     *
     * @return hopital[]
     */
    public function findAll(): array
    {
        $sql = "SELECT * FROM Hopital
            ORDER BY nom_hopital ASC";

        $stmt = $this->connexionBdd->query($sql);

        $hopitaux = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

            $hopitaux[] = new Hopital(
                (int) $row['id_hopital'],
                $row['nom_hopital'],
                $row['commune']
            );
        }

        return $hopitaux;
    }

    /**
     * Récupérer un hôpital par son ID
     *
     * @param $id_hopital
     * @return hopital|null
     */
    public function findById(int $idHopital): ?Hopital
    {
        $sql = "SELECT * FROM Hopital
            WHERE id_hopital = :id";

        $stmt = $this->connexionBdd->prepare($sql);

        $stmt->execute(['id' => $idHopital]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new Hopital(
                (int) $row['id_hopital'],
                $row['nom_hopital'],
                $row['commune']
            );
        }

        return null;
    }

    /**
     * Ajouter un hôpital
     *
     * @param hopital $hopital
     */
    public function create(Hopital $hopital): void
    {
        $sql = "INSERT INTO Hopital (nom_hopital, commune)
            VALUES (:nom, :commune)";

        $stmt = $this->connexionBdd->prepare($sql);

        $stmt->execute([
            'nom' => $hopital->getNom(),
            'commune' => $hopital->getCommune()
        ]);
    }

    /**
     * Modifier un hôpital
     *
     * @param hopital $hopital
     */
    public function update(Hopital $hopital): void
    {
        $sql = "UPDATE Hopital
            SET nom_hopital = :nom,
                commune = :commune
            WHERE id_hopital = :id";

        $stmt = $this->connexionBdd->prepare($sql);

        $stmt->execute([
            'id' => $hopital->getIdHopital(),
            'nom' => $hopital->getNom(),
            'commune' => $hopital->getCommune()
        ]);
    }

    /**
     * Supprimer un hôpital
     *
     * @param $id_hopital
     */
    public function delete(int $idHopital): void
    {
        $sql = "DELETE FROM Hopital
            WHERE id_hopital = :id";

        $stmt = $this->connexionBdd->prepare($sql);

        $stmt->execute(['id' => $idHopital]);
    }
    public function estUtilise(int $idHopital): bool
    {
        $sql = "SELECT COUNT(*)
            FROM Exercer
            WHERE ref_hopital = :id";

        $stmt = $this->connexionBdd->prepare($sql);

        $stmt->execute(['id' => $idHopital]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function findAllAvecNombreMedecins(): array
    {
        $sql = "
        SELECT
            h.id_hopital,
            h.nom_hopital,
            h.commune,
            COUNT(DISTINCT e.ref_medecin) AS nombre_medecins
        FROM Hopital h
        LEFT JOIN Exercer e
            ON h.id_hopital = e.ref_hopital
        GROUP BY
            h.id_hopital,
            h.nom_hopital,
            h.commune
        ORDER BY h.nom_hopital ASC
    ";

        $stmt = $this->connexionBdd->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}