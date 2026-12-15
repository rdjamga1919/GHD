<?php

require_once __DIR__ . '/../bdd/Bdd.php';
require_once __DIR__ . '/../modele/Candidature.php';

class CandidatureRepository
{
    /** Statuts pour lesquels un étudiant peut retirer sa candidature (« en_attente » : pas encore traitée). */
    public const STATUTS_RETRAIT = ['en_attente'];

    public const DECISIONS_PARTENAIRE = [
        'accepter' => 'accepte',
        'refuser' => 'bloque',
    ];

    private $connexionBdd;

    public function __construct()
    {
        $this->connexionBdd = (new Bdd())->getConnexionBdd();
    }

    public function getNbCandidature(): int
    {
        $sql = "SELECT COUNT(*) FROM Candidature";
        $req = $this->connexionBdd->query($sql);
        return $req->fetchColumn();
    }

    public function getCandidature($idCandidature)
    {
        $sql = "SELECT * FROM Candidature WHERE id_candidature = :idCandidature";
        $req = $this->connexionBdd->prepare($sql);
        $req->bindValue(':idCandidature', $idCandidature, PDO::PARAM_INT);
        $req->execute();
        $result = $req->fetch();
        if (!$result) {
            return null;
        }
        return new Candidature($result["id_candidature"], $result["motivation"], $result["date_candidature"], $result["statut"], $result["ref_utilisateur"], $result["ref_offre"]);
    }

    public function getAllCandidature(): array
    {
        $sql = "SELECT * FROM Candidature";
        $req = $this->connexionBdd->prepare($sql);
        $req->execute();
        $results = $req->fetchAll();
        $tabCandidature = [];
        foreach ($results as $result) {
            $tabCandidature[] = new Candidature($result["id_candidature"], $result["motivation"], $result["date_candidature"], $result["statut"], $result["ref_utilisateur"], $result["ref_offre"]);
        }
        return $tabCandidature;
    }

    public function ajouterCandidature(Candidature $candidature, bool $joindreCv = false): void
    {
        $sql = "INSERT INTO Candidature (motivation, date_candidature, statut, ref_utilisateur, ref_offre)
                VALUES (:motivation, :date_candidature, :statut, :ref_utilisateur, :ref_offre)";
        if ($joindreCv) {
            $sql = "INSERT INTO Candidature
                        (motivation, date_candidature, statut, ref_utilisateur, ref_offre, cv_pdf, cv_ref_entreprise)
                    SELECT :motivation, :date_candidature, :statut, :ref_utilisateur, :ref_offre,
                           cv.pdf, auteur.ref_entreprise
                    FROM Cv_profil cv
                    JOIN Offre o ON o.id_offre = :offre_cv AND o.etat = 'ouverte'
                    JOIN Partenaire auteur ON auteur.ref_utilisateur = o.ref_utilisateur
                    WHERE cv.ref_utilisateur = :proprietaire_cv
                      AND (o.ref_entreprise IS NULL OR o.ref_entreprise = auteur.ref_entreprise)";
        }
        $req = $this->connexionBdd->prepare($sql);
        $req->bindValue(':motivation', $candidature->getMotivation());
        $req->bindValue(':date_candidature', $candidature->getDateCandidature());
        $req->bindValue(':statut', $candidature->getStatut());
        $req->bindValue(':ref_utilisateur', $candidature->getRefUtilisateur());
        $req->bindValue(':ref_offre', $candidature->getRefOffre());
        if ($joindreCv) {
            $req->bindValue(':proprietaire_cv', $candidature->getRefUtilisateur(), PDO::PARAM_INT);
            $req->bindValue(':offre_cv', $candidature->getRefOffre(), PDO::PARAM_INT);
        }
        $req->execute();
        if ($joindreCv && $req->rowCount() !== 1) {
            throw new DomainException("CV ou offre indisponible. Vérifie ton profil et l’offre ou décoche la case.");
        }
    }

    public function modifierCandidature(Candidature $candidature): void
    {
        $sql = "UPDATE Candidature
                SET motivation = :motivation, date_candidature = :date_candidature, statut = :statut, ref_utilisateur = :ref_utilisateur, ref_offre = :ref_offre
                WHERE id_candidature = :id_candidature";
        $req = $this->connexionBdd->prepare($sql);
        $req->bindValue(':id_candidature', $candidature->getIdCandidature(), PDO::PARAM_INT);
        $req->bindValue(':motivation', $candidature->getMotivation());
        $req->bindValue(':date_candidature', $candidature->getDateCandidature());
        $req->bindValue(':statut', $candidature->getStatut());
        $req->bindValue(':ref_utilisateur', $candidature->getRefUtilisateur());
        $req->bindValue(':ref_offre', $candidature->getRefOffre());
        $req->execute();
    }

    public function supprimerCandidature($idCandidature): void
    {
        $sql = "DELETE FROM Candidature WHERE id_candidature = :idCandidature";
        $req = $this->connexionBdd->prepare($sql);
        $req->bindValue(':idCandidature', $idCandidature, PDO::PARAM_INT);
        $req->execute();
    }
    public function getCandidaturesParOffre(int $idOffre, int $idUtilisateur): array
    {
        $sql = "SELECT
                c.id_candidature,
                c.date_candidature,
                c.motivation,
                c.statut,
                u.nom,
                u.prenom,
                u.email,
                (c.cv_pdf IS NOT NULL AND c.cv_ref_entreprise = gestionnaire.ref_entreprise) AS avec_cv,
                o.titre AS titre_offre
            FROM Candidature c
            JOIN Offre o ON o.id_offre = c.ref_offre
            JOIN Utilisateur u ON u.id_utilisateur = c.ref_utilisateur
            JOIN Partenaire auteur ON auteur.ref_utilisateur = o.ref_utilisateur
            JOIN Partenaire gestionnaire ON gestionnaire.ref_entreprise = auteur.ref_entreprise
            WHERE c.ref_offre = :id_offre
              AND gestionnaire.ref_utilisateur = :id_utilisateur
            ORDER BY c.date_candidature DESC";

        $req = $this->connexionBdd->prepare($sql);

        $req->execute([
            'id_offre' => $idOffre,
            'id_utilisateur' => $idUtilisateur
        ]);

        return $req->fetchAll(PDO::FETCH_ASSOC);
    }
    // Le statut et l'entreprise sont vérifiés dans la mise à jour elle-même.
    public function traiterCandidaturePartenaire(
        int $idCandidature,
        int $idOffre,
        int $idUtilisateur,
        string $decision
    ): bool {
        $statut = self::DECISIONS_PARTENAIRE[$decision] ?? null;
        if ($statut === null) {
            return false;
        }

        $sql = "UPDATE Candidature SET statut = :statut
                WHERE id_candidature = :id_candidature
                  AND ref_offre = :id_offre
                  AND statut = 'en_attente'
                  AND EXISTS (
                      SELECT 1 FROM Offre o
                      JOIN Partenaire auteur ON auteur.ref_utilisateur = o.ref_utilisateur
                      JOIN Partenaire gestionnaire ON gestionnaire.ref_entreprise = auteur.ref_entreprise
                      WHERE o.id_offre = Candidature.ref_offre
                        AND gestionnaire.ref_utilisateur = :id_utilisateur
                  )";

        $req = $this->connexionBdd->prepare($sql);
        $req->execute([
            'statut' => $statut,
            'id_candidature' => $idCandidature,
            'id_offre' => $idOffre,
            'id_utilisateur' => $idUtilisateur,
        ]);

        return $req->rowCount() === 1;
    }

    /**
     * Récupère toutes les candidatures d'un étudiant
     * avec les informations de l'offre et de l'entreprise.
     */
    public function findByEtudiant(int $idUtilisateur): array
    {
        $sql = "SELECT
                c.id_candidature,
                c.date_candidature,
                c.statut,
                o.id_offre,
                o.titre AS titre_offre,
                e.id_entreprise,
                e.nom_entreprise
            FROM Candidature c
            JOIN Offre o ON o.id_offre = c.ref_offre
            LEFT JOIN Partenaire p
                ON p.ref_utilisateur = o.ref_utilisateur
            LEFT JOIN Entreprise e
                ON e.id_entreprise = p.ref_entreprise
            WHERE c.ref_utilisateur = :idUtilisateur
            ORDER BY c.date_candidature DESC,
                     c.id_candidature DESC";

        $req = $this->connexionBdd->prepare($sql);

        $req->bindValue(
            ':idUtilisateur',
            $idUtilisateur,
            PDO::PARAM_INT
        );

        $req->execute();

        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Indique si l'étudiant a déjà postulé à cette offre.
     */
    public function candidatureExiste(int $idUtilisateur, int $idOffre): bool
    {
        $sql = "SELECT 1 FROM candidature
                WHERE ref_utilisateur = :idUtilisateur AND ref_offre = :idOffre
                LIMIT 1";
        $req = $this->connexionBdd->prepare($sql);
        $req->bindValue(':idUtilisateur', $idUtilisateur, PDO::PARAM_INT);
        $req->bindValue(':idOffre', $idOffre, PDO::PARAM_INT);
        $req->execute();
        return (bool) $req->fetchColumn();
    }

    /**
     * Candidature appartenant à cet étudiant, ou null si elle n'existe pas
     * ou appartient à quelqu'un d'autre (les deux cas sont volontairement indiscernables).
     */
    public function getCandidatureDeEtudiant(int $idCandidature, int $idUtilisateur): ?array
    {
        $sql = "SELECT id_candidature, statut, ref_offre
                FROM candidature
                WHERE id_candidature = :idCandidature AND ref_utilisateur = :idUtilisateur";
        $req = $this->connexionBdd->prepare($sql);
        $req->bindValue(':idCandidature', $idCandidature, PDO::PARAM_INT);
        $req->bindValue(':idUtilisateur', $idUtilisateur, PDO::PARAM_INT);
        $req->execute();
        $row = $req->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Retire (supprime) la candidature d'un étudiant.
     * La propriété ET le statut sont vérifiés dans la requête de suppression elle-même :
     * on ne peut jamais supprimer la candidature d'un autre, ni une candidature déjà traitée.
     *
     * @return bool true si exactement une candidature a été supprimée
     */
    public function retirerCandidature(int $idCandidature, int $idUtilisateur): bool
    {
        $statuts = self::STATUTS_RETRAIT;
        $marqueurs = implode(',', array_fill(0, count($statuts), '?'));
        $sql = "DELETE FROM candidature
                WHERE id_candidature = ? AND ref_utilisateur = ? AND statut IN ($marqueurs)";
        $req = $this->connexionBdd->prepare($sql);
        $req->execute(array_merge([$idCandidature, $idUtilisateur], $statuts));
        return $req->rowCount() === 1;
    }
}
