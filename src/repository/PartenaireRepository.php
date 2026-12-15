<?php

require_once __DIR__ . '/../bdd/Bdd.php';
require_once __DIR__ . '/../modele/Partenaire.php';
require_once __DIR__ . '/UtilisateurRepository.php';

class PartenaireRepository
{
    private $connexionBdd;

    private const SELECT = 'SELECT u.*, p.id_partenaire, p.poste, p.ref_entreprise
                            FROM Utilisateur u
                            JOIN Partenaire p ON p.ref_utilisateur = u.id_utilisateur';

    public function __construct(?PDO $connexionBdd = null)
    {
        $this->connexionBdd = $connexionBdd ?? (new Bdd())->getConnexionBdd();
    }

    private function hydrate(array $row): Partenaire
    {
        return new Partenaire(
            (int) $row['id_utilisateur'], $row['nom'], $row['prenom'], $row['email'], $row['mot_de_passe'],
            $row['poste'], $row['ref_entreprise'] === null ? null : (int) $row['ref_entreprise'], (int) $row['id_partenaire'],
            $row['statut'], $row['date_creation']        );
    }

    public function findAll(): array
    {
        return array_map([$this, 'hydrate'], $this->connexionBdd->query(self::SELECT)->fetchAll());
    }

    public function findById(int $idUtilisateur): ?Partenaire
    {
        $stmt = $this->connexionBdd->prepare(self::SELECT . ' WHERE u.id_utilisateur = :id');
        $stmt->execute(['id' => $idUtilisateur]);
        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    // Partenaires (comptes validés) rattachés à une entreprise : jointure Partenaire / Utilisateur
    public function getPartenairesParEntreprise(int $idEntreprise): array
    {
        $stmt = $this->connexionBdd->prepare(
            self::SELECT . ' WHERE p.ref_entreprise = :entreprise AND u.statut = "actif"
                             ORDER BY u.nom, u.prenom'
        );
        $stmt->bindValue(':entreprise', $idEntreprise, PDO::PARAM_INT);
        $stmt->execute();
        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function demanderRattachement(int $idUtilisateur, int $idEntreprise): void
    {
        $requete = $this->connexionBdd->prepare(
            'INSERT INTO Demande_rattachement_partenaire (ref_utilisateur, ref_entreprise)
             SELECT p.ref_utilisateur, e.id_entreprise
             FROM Partenaire p JOIN Entreprise e ON e.id_entreprise = ?
             WHERE p.ref_utilisateur = ? AND (p.ref_entreprise IS NULL OR p.ref_entreprise <> e.id_entreprise)'
        );
        try {
            $requete->execute([$idEntreprise, $idUtilisateur]);
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                throw new DomainException('Une demande de rattachement est déjà en attente.');
            }
            throw $exception;
        }

        if ($requete->rowCount() !== 1) {
            throw new DomainException('Entreprise invalide ou déjà rattachée à ton profil.');
        }
    }

    public function derniereDemandeRattachement(int $idUtilisateur): ?array
    {
        $requete = $this->connexionBdd->prepare(
            'SELECT d.statut, e.nom_entreprise
             FROM Demande_rattachement_partenaire d JOIN Entreprise e ON e.id_entreprise = d.ref_entreprise
             WHERE d.ref_utilisateur = ? ORDER BY d.id_demande DESC LIMIT 1'
        );
        $requete->execute([$idUtilisateur]);
        return $requete->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function insert(Partenaire $p): int
    {
        // Une transaction déjà ouverte reste sous la responsabilité de l'appelant.
        $transactionPropre = !$this->connexionBdd->inTransaction();
        if ($transactionPropre) {
            $this->connexionBdd->beginTransaction();
        }
        try {
            $idUtilisateur = (new UtilisateurRepository($this->connexionBdd))->insert($p);
            $stmt = $this->connexionBdd->prepare(
                'INSERT INTO Partenaire (poste, ref_utilisateur, ref_entreprise)
                 VALUES (:poste, :utilisateur, :entreprise)'
            );
            $stmt->execute([
                'poste'       => $p->getPoste(),
                'utilisateur' => $idUtilisateur,
                'entreprise'  => $p->getRefEntreprise(),
            ]);
            if ($transactionPropre) {
                $this->connexionBdd->commit();
            }
            return $idUtilisateur;
        } catch (Throwable $ex) {
            if ($transactionPropre && $this->connexionBdd->inTransaction()) {
                $this->connexionBdd->rollBack();
            }
            throw $ex;
        }
    }

    public function update(Partenaire $p): void
    {
        // Une transaction déjà ouverte reste sous la responsabilité de l'appelant.
        $transactionPropre = !$this->connexionBdd->inTransaction();
        if ($transactionPropre) {
            $this->connexionBdd->beginTransaction();
        }
        try {
            (new UtilisateurRepository($this->connexionBdd))->update($p);
            $stmt = $this->connexionBdd->prepare(
                'UPDATE Partenaire SET poste = :poste
                 WHERE ref_utilisateur = :utilisateur'
            );
            $stmt->execute([
                'poste'       => $p->getPoste(),
                'utilisateur' => $p->getIdUtilisateur(),
            ]);
            if ($transactionPropre) {
                $this->connexionBdd->commit();
            }
        } catch (Throwable $ex) {
            if ($transactionPropre && $this->connexionBdd->inTransaction()) {
                $this->connexionBdd->rollBack();
            }
            throw $ex;
        }
    }

    public function delete(int $idUtilisateur): void
    {
        // Une transaction déjà ouverte reste sous la responsabilité de l'appelant.
        $transactionPropre = !$this->connexionBdd->inTransaction();
        if ($transactionPropre) {
            $this->connexionBdd->beginTransaction();
        }
        try {
            $this->connexionBdd->prepare('DELETE FROM Partenaire WHERE ref_utilisateur = :id')->execute(['id' => $idUtilisateur]);
            (new UtilisateurRepository($this->connexionBdd))->delete($idUtilisateur);
            if ($transactionPropre) {
                $this->connexionBdd->commit();
            }
        } catch (Throwable $ex) {
            if ($transactionPropre && $this->connexionBdd->inTransaction()) {
                $this->connexionBdd->rollBack();
            }
            throw $ex;
        }
    }

}