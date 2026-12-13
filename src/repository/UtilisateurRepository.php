<?php

require_once __DIR__ . '/../bdd/Bdd.php';
require_once __DIR__ . '/../modele/Utilisateur.php';

class UtilisateurRepository
{
    private $connexionBdd;

    public function __construct(?PDO $connexionBdd = null)
    {
        $this->connexionBdd = $connexionBdd ?? (new Bdd())->getConnexionBdd();
    }

    private function hydrate(array $row): Utilisateur
    {
        return new Utilisateur(
            (int) $row['id_utilisateur'],
            $row['nom'],
            $row['prenom'],
            $row['email'],
            $row['mot_de_passe'],
            $row['role'],
            $row['statut'],
            $row['date_creation']
        );
    }

    public function findAll(): array
    {
        $stmt = $this->connexionBdd->query('SELECT * FROM Utilisateur');
        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function findById(int $id): ?Utilisateur
    {
        $stmt = $this->connexionBdd->prepare('SELECT * FROM Utilisateur WHERE id_utilisateur = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    public function findByEmail(string $email): ?Utilisateur
    {
        $stmt = $this->connexionBdd->prepare('SELECT * FROM Utilisateur WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    public function insert(Utilisateur $u): int
    {
        $stmt = $this->connexionBdd->prepare(
            'INSERT INTO Utilisateur
            (nom, prenom, email, mot_de_passe, role, statut)
         VALUES
            (:nom, :prenom, :email, :mdp, :role, :statut)'
        );

        $stmt->execute([
            'nom'    => $u->getNom(),
            'prenom' => $u->getPrenom(),
            'email'  => $u->getEmail(),
            'mdp'    => password_hash(
                $u->getMotDePasse(),
                PASSWORD_DEFAULT
            ),
            'role'   => $u->getRole(),
            'statut' => $u->getStatut()
        ]);

        return (int) $this->connexionBdd->lastInsertId();
    }

    public function update(Utilisateur $u): void
    {
        $this->modifierUtilisateur($u);
    }

    public function modifierUtilisateur(Utilisateur $utilisateur): void
    {
        $stmt = $this->connexionBdd->prepare(
            'UPDATE Utilisateur
             SET nom = :nom, prenom = :prenom, email = :email
             WHERE id_utilisateur = :id'
        );
        $stmt->execute([
            'nom'    => $utilisateur->getNom(),
            'prenom' => $utilisateur->getPrenom(),
            'email'  => $utilisateur->getEmail(),
            'id'     => $utilisateur->getIdUtilisateur(),
        ]);
    }

    public function emailExistePourAutreUtilisateur(string $email, int $idUtilisateur): bool
    {
        $stmt = $this->connexionBdd->prepare(
            'SELECT COUNT(*) FROM Utilisateur
             WHERE email = :email AND id_utilisateur <> :id'
        );
        $stmt->execute(['email' => $email, 'id' => $idUtilisateur]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function modifierMotDePasseUtilisateur(int $idUtilisateur, string $motDePasseHash): void
    {
        $stmt = $this->connexionBdd->prepare(
            'UPDATE Utilisateur SET mot_de_passe = :mot_de_passe
             WHERE id_utilisateur = :id'
        );
        $stmt->execute(['mot_de_passe' => $motDePasseHash, 'id' => $idUtilisateur]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->connexionBdd->prepare('DELETE FROM Utilisateur WHERE id_utilisateur = :id');
        $stmt->execute(['id' => $id]);
    }

    public function getUtilisateursEnAttente(): array
    {
        $stmt = $this->connexionBdd->query(
            "SELECT * FROM Utilisateur
         WHERE statut = 'en_attente'"
        );

        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }
    public function getUtilisateursActif(): array
    {
        $stmt = $this->connexionBdd->query(
            "SELECT * FROM Utilisateur
         WHERE statut = 'actif'"
        );

        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    public function getUtilisateursBloques(): array
    {
        $stmt = $this->connexionBdd->query(
            "SELECT * FROM Utilisateur
         WHERE statut = 'bloque'"
        );

        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }
//    public function bloquerUtilisateur(int $idUtilisateur){
//        $mdpTemporaire = bin2hex(random_bytes(16));
//        $mdpHash = password_hash($mdpTemporaire, PASSWORD_DEFAULT);
//        $sql = "UPDATE utilisateur
//            SET etat_du_compte = 'bloqué', mdp = :mdp
//            WHERE id_utilisateur = :id_utilisateur";
//        $req = $this->connexionBdd->prepare($sql);
//        $req->bindValue(':mdp', $mdpHash);
//        $req->bindValue(':id_utilisateur', $idUtilisateur, PDO::PARAM_INT);
//        $req->execute();
//    }

    private function modifierStatut(
        int $idUtilisateur,
        string $ancienStatut,
        string $nouveauStatut
    ): bool
    {
        $stmt = $this->connexionBdd->prepare(
            "UPDATE Utilisateur
         SET statut = :nouveauStatut
         WHERE id_utilisateur = :id
         AND statut = :ancienStatut
         AND role != 'gestionnaire'"
        );

        $stmt->execute([
            'nouveauStatut' => $nouveauStatut,
            'ancienStatut'  => $ancienStatut,
            'id'            => $idUtilisateur
        ]);

        return $stmt->rowCount() === 1;
    }
    public function validerInscription(int $idUtilisateur): bool
    {
        return $this->modifierStatut(
            $idUtilisateur,
            'en_attente',
            'actif'
        );
    }

    public function bloquerUtilisateur(int $idUtilisateur): bool
    {
        return $this->modifierStatut(
            $idUtilisateur,
            'actif',
            'bloque'
        );
    }

    public function debloquerUtilisateur(int $idUtilisateur): bool
    {
        return $this->modifierStatut(
            $idUtilisateur,
            'bloque',
            'actif'
        );
    }

    public function refuserInscription(int $idUtilisateur): bool
    {
        $stmt = $this->connexionBdd->prepare(
            "DELETE FROM Utilisateur
         WHERE id_utilisateur = :id
         AND statut = 'en_attente'
         AND role != 'gestionnaire'"
        );

        $stmt->execute(['id' => $idUtilisateur]);

        return $stmt->rowCount() === 1;
    }
    public function rechercherUtilisateurs(string $recherche = '',string $role = '', string $statut = ''): array{
        $sql = "SELECT * FROM Utilisateur WHERE 1 = 1";
        $parametres = [];

        if ($recherche !== '') {
            $sql .= " AND (
            nom LIKE :nom
            OR prenom LIKE :prenom
            OR email LIKE :email
        )";

            $parametres['nom'] = '%' . $recherche . '%';
            $parametres['prenom'] = '%' . $recherche . '%';
            $parametres['email'] = '%' . $recherche . '%';
        }

        if ($role !== '') {
            $sql .= " AND role = :role";
            $parametres['role'] = $role;
        }

        if ($statut !== '') {
            $sql .= " AND statut = :statut";
            $parametres['statut'] = $statut;
        }

        $sql .= " ORDER BY nom ASC, prenom ASC";

        $stmt = $this->connexionBdd->prepare($sql);
        $stmt->execute($parametres);

        $utilisateurs = [];

        foreach ($stmt->fetchAll() as $row) {
            $utilisateurs[] = $this->hydrate($row);
        }

        return $utilisateurs;
    }

    /**
     * Invalide les jetons actifs précédents puis enregistre le hash du nouveau jeton.
     *
     * @param int $idUtilisateur
     * @param string $tokenHash
     * @param string $dateExpiration
     * @return bool
     */
    public function enregistrerJetonReinitialisation(int $idUtilisateur, string $tokenHash): bool
    {
        $this->connexionBdd->beginTransaction();

        try {
            $stmtInvalidate = $this->connexionBdd->prepare(
                'UPDATE reinitialisation_mot_de_passe
                 SET utilise_le = NOW()
                 WHERE utilisateur_id = :id_utilisateur AND utilise_le IS NULL'
            );
            $stmtInvalidate->execute(['id_utilisateur' => $idUtilisateur]);

            $stmtInsert = $this->connexionBdd->prepare(
                'INSERT INTO reinitialisation_mot_de_passe (utilisateur_id, token_hash, date_expiration)
     VALUES (:id_utilisateur, :token_hash, DATE_ADD(NOW(), INTERVAL 30 MINUTE))'
            );

            $stmtInsert->execute([
                'id_utilisateur' => $idUtilisateur,
                'token_hash' => $tokenHash,
            ]);

            $this->connexionBdd->commit();
            return true;
        } catch (Throwable $e) {
            $this->connexionBdd->rollBack();
            error_log('[UtilisateurRepository] Erreur enregistrement jeton : ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Recherche un jeton valide (non utilisé et non expiré).
     *
     * @param string $tokenHash
     * @return array<string, mixed>|null
     */
    public function trouverJetonReinitialisationValide(string $tokenHash): ?array
    {
        $stmt = $this->connexionBdd->prepare(
            'SELECT r.id, r.utilisateur_id, r.date_expiration, r.utilise_le, u.email
             FROM reinitialisation_mot_de_passe r
             INNER JOIN Utilisateur u ON u.id_utilisateur = r.utilisateur_id
             WHERE r.token_hash = :token_hash
               AND r.utilise_le IS NULL
               AND r.date_expiration > NOW()
             LIMIT 1'
        );
        $stmt->execute(['token_hash' => $tokenHash]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    /**
     * Met à jour le mot de passe et invalide les jetons de réinitialisation associés.
     *
     * @param int $idUtilisateur
     * @param int $idJeton
     * @param string $nouveauMotDePasseHash
     * @return bool
     */
    public function reinitialiserMotDePasseAvecJeton(int $idUtilisateur, int $idJeton, string $nouveauMotDePasseHash): bool
    {
        $this->connexionBdd->beginTransaction();

        try {
            $stmtToken = $this->connexionBdd->prepare(
                'UPDATE reinitialisation_mot_de_passe
                SET utilise_le = NOW()
                WHERE id = :id_jeton
                  AND utilisateur_id = :id_utilisateur
                  AND utilise_le IS NULL
                  AND date_expiration > NOW()'
            );
            $stmtToken->execute([
                'id_utilisateur' => $idUtilisateur,
                'id_jeton'       => $idJeton,
            ]);

            if ($stmtToken->rowCount() !== 1) {
                $this->connexionBdd->rollBack();
                return false;
            }

            $this->modifierMotDePasseUtilisateur($idUtilisateur, $nouveauMotDePasseHash);
            $this->connexionBdd->commit();

            return true;

        } catch (Throwable $e) {
            $this->connexionBdd->rollBack();
            error_log('[UtilisateurRepository] Erreur réinitialisation mot de passe : ' . $e->getMessage());
            return false;
        }
    }
}
