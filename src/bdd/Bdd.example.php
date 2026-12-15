<?php
// Modèle à copier vers Bdd.php, puis à adapter à votre environnement MySQL.

/**
 * Connexion PDO à la base MySQL du projet (modèle de src/bdd/Bdd.php).
 *
 * Le vrai fichier Bdd.php contient les identifiants locaux de chaque
 * développeur : il n'est jamais versionné. Cette classe est utilisée par tous
 * les repositories, qui appellent getConnexionBdd().
 *
 * Exemple :
 *
 *     $pdo = (new Bdd())->getConnexionBdd();
 */
class Bdd
{
    /** @var PDO Connexion ouverte (mode d'erreur : exceptions). */
    private $connexionBdd;
    /** @var string Utilisateur MySQL. */
    private $identifiant = "UTILISATEUR_MYSQL_A_RENSEIGNER";
    /** @var string Mot de passe MySQL. */
    private $motDePasse = "MOT_DE_PASSE_MYSQL_A_RENSEIGNER";
    /** @var string Nom de la base de données. */
    private $nomBdd = "BASE_MYSQL_A_RENSEIGNER";
    /** @var string Hôte MySQL. */
    private $host = "HOTE_MYSQL_A_RENSEIGNER";

    /**
     * Ouvre la connexion MySQL (jeu de caractères utf8mb4).
     *
     * @throws PDOException si le serveur est injoignable ou si les
     *                      identifiants ou le nom de la base sont invalides.
     */
    public function __construct()
    {
        try {
            $this->connexionBdd = new PDO(
                "mysql:host=" . $this->host
                . ";dbname=" . $this->nomBdd
                . ";charset=utf8mb4",
                $this->identifiant,
                $this->motDePasse
            );

            $this->connexionBdd->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException $e) {
            throw $e;
        }
    }

    /**
     * Retourne la connexion ouverte par le constructeur.
     *
     * @return PDO Connexion MySQL, configurée avec PDO::ERRMODE_EXCEPTION.
     */
    public function getConnexionBdd(): PDO
    {
        return $this->connexionBdd;
    }
}
