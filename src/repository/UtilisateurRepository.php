<?php

declare(strict_types=1);

require_once __DIR__ . '/../modele/Utilisateur.php';

/**
 * Dépôt d'accès aux données pour Utilisateur et les jetons de réinitialisation.
 */
class UtilisateurRepository
{
    /**
     * @var PDO
     */
    private PDO $connexionBdd;

    /**
     * Initialise le dépôt avec une connexion PDO.
     *
     * @param PDO|null $connexionBdd
     */
    public function __construct(?PDO $connexionBdd = null)
    {
        $this->connexionBdd = $connexionBdd ?? self::creerConnexionParDefaut();
    }

    /**
     * Crée une connexion PDO vers la base gdh_hsp à partir des variables d'environnement ou des valeurs locales.
     *
     * @return PDO
     */
    private static function creerConnexionParDefaut(): PDO
    {
        $hote = getenv('DB_HOST') ?: 'localhost';
        $nomBase = getenv('DB_NAME') ?: 'gdh_hsp';
        $utilisateur = getenv('DB_USER') ?: 'root';
        $motDePasse = getenv('DB_PASS') ?: '';

        $dsn = "mysql:host={$hote};dbname={$nomBase};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        return new PDO($dsn, $utilisateur, $motDePasse, $options);
    }

    /**
     * Hydrate une ligne SQL en objet Utilisateur.
     *
     * @param array<string, mixed> $row
     * @return Utilisateur
     */
    private function hydrate(array $row): Utilisateur
    {
        return new Utilisateur(
            (int) $row['id_utilisateur'],
            (string) $row['nom'],
            (string) $row['prenom'],
            (string) $row['email'],
            (string) $row['mot_de_passe'],
            (string) $row['role'],
            (bool) $row['est_valide'],
            (string) $row['date_creation']
        );
    }

    /**
     * Récupère tous les utilisateurs.
     *
     * @return array<int, Utilisateur>
     */
    public function findAll(): array
    {
        $stmt = $this->connexionBdd->query('SELECT * FROM Utilisateur');
        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    /**
     * Recherche un utilisateur par son identifiant.
     *
     * @param int $id
     * @return Utilisateur|null
     */
    public function findById(int $id): ?Utilisateur
    {
        $stmt = $this->connexionBdd->prepare('SELECT * FROM Utilisateur WHERE id_utilisateur = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    /**
     * Recherche un utilisateur par son adresse e-mail.
     *
     * @param string $email
     * @return Utilisateur|null
     */
    public function findByEmail(string $email): ?Utilisateur
    {
        $stmt = $this->connexionBdd->prepare('SELECT * FROM Utilisateur WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null;
    }

    /**
     * Insère un utilisateur en base.
     *
     * @param Utilisateur $u
     * @return int
     */
    public function insert(Utilisateur $u): int
    {
        $stmt = $this->connexionBdd->prepare(
            'INSERT INTO Utilisateur (nom, prenom, email, mot_de_passe, role, est_valide)
             VALUES (:nom, :prenom, :email, :mdp, :role, :valide)'
        );
        $stmt->execute([
            'nom'    => $u->getNom(),
            'prenom' => $u->getPrenom(),
            'email'  => $u->getEmail(),
            'mdp'    => password_hash($u->getMotDePasse(), PASSWORD_DEFAULT),
            'role'   => $u->getRole(),
            'valide' => (int) $u->estValide(),
        ]);
        return (int) $this->connexionBdd->lastInsertId();
    }

    /**
     * Met à jour les informations d'un utilisateur.
     *
     * @param Utilisateur $u
     * @return void
     */
    public function update(Utilisateur $u): void
    {
        $stmt = $this->connexionBdd->prepare(
            'UPDATE Utilisateur
             SET nom = :nom, prenom = :prenom, email = :email, role = :role, est_valide = :valide
             WHERE id_utilisateur = :id'
        );
        $stmt->execute([
            'nom'    => $u->getNom(),
            'prenom' => $u->getPrenom(),
            'email'  => $u->getEmail(),
            'role'   => $u->getRole(),
            'valide' => (int) $u->estValide(),
            'id'     => $u->getIdUtilisateur(),
        ]);
    }

    /**
     * Met à jour le nom, le prénom et l'e-mail d'un utilisateur.
     *
     * @param Utilisateur $utilisateur
     * @return void
     */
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

    /**
     * Vérifie si un e-mail appartient déjà à un autre utilisateur.
     *
     * @param string $email
     * @param int $idUtilisateur
     * @return bool
     */
    public function emailExistePourAutreUtilisateur(string $email, int $idUtilisateur): bool
    {
        $stmt = $this->connexionBdd->prepare(
            'SELECT COUNT(*) FROM Utilisateur
             WHERE email = :email AND id_utilisateur <> :id'
        );
        $stmt->execute(['email' => $email, 'id' => $idUtilisateur]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Met à jour le mot de passe haché d'un utilisateur.
     *
     * @param int $idUtilisateur
     * @param string $motDePasseHash
     * @return void
     */
    public function modifierMotDePasseUtilisateur(int $idUtilisateur, string $motDePasseHash): void
    {
        $stmt = $this->connexionBdd->prepare(
            'UPDATE Utilisateur SET mot_de_passe = :mot_de_passe
             WHERE id_utilisateur = :id'
        );
        $stmt->execute(['mot_de_passe' => $motDePasseHash, 'id' => $idUtilisateur]);
    }

    /**
     * Supprime un utilisateur par son identifiant.
     *
     * @param int $id
     * @return void
     */
    public function delete(int $id): void
    {
        $stmt = $this->connexionBdd->prepare('DELETE FROM Utilisateur WHERE id_utilisateur = :id');
        $stmt->execute(['id' => $id]);
    }

    /**
     * Retourne les utilisateurs non validés.
     *
     * @return array<int, Utilisateur>
     */
    public function getUtilisateursEnAttente(): array
    {
        $stmt = $this->connexionBdd->query('SELECT * FROM Utilisateur WHERE est_valide = 0');
        return array_map([$this, 'hydrate'], $stmt->fetchAll());
    }

    /**
     * Invalide les jetons actifs précédents puis enregistre le hash du nouveau jeton.
     *
     * @param int $idUtilisateur
     * @param string $tokenHash
     * @param string $dateExpiration
     * @return bool
     */
    public function enregistrerJetonReinitialisation(int $idUtilisateur, string $tokenHash, string $dateExpiration): bool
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
                 VALUES (:id_utilisateur, :token_hash, :date_expiration)'
            );
            $stmtInsert->execute([
                'id_utilisateur'  => $idUtilisateur,
                'token_hash'      => $tokenHash,
                'date_expiration' => $dateExpiration,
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
            $this->modifierMotDePasseUtilisateur($idUtilisateur, $nouveauMotDePasseHash);

            $stmtToken = $this->connexionBdd->prepare(
                'UPDATE reinitialisation_mot_de_passe
                 SET utilise_le = NOW()
                 WHERE utilisateur_id = :id_utilisateur AND (id = :id_jeton OR utilise_le IS NULL)'
            );
            $stmtToken->execute([
                'id_utilisateur' => $idUtilisateur,
                'id_jeton'       => $idJeton,
            ]);

            $this->connexionBdd->commit();
            return true;
        } catch (Throwable $e) {
            $this->connexionBdd->rollBack();
            error_log('[UtilisateurRepository] Erreur réinitialisation mot de passe : ' . $e->getMessage());
            return false;
        }
    }
}