<?php

require_once __DIR__ . '/../bdd/Bdd.php';

class AdminDashboardRepository
{
    // Clés lues dans le résultat de la requête et renvoyées par getStatistiques().
    private const CLES_STATISTIQUES = [
        'utilisateurs',
        'comptes_en_attente',
        'entreprises',
        'etablissements',
        'evenements',
        'offres',
    ];

    private $connexionBdd;

    public function __construct(?PDO $connexionBdd = null)
    {
        $this->connexionBdd = $connexionBdd ?? (new Bdd())->getConnexionBdd();
    }

    /**
     * Indicateurs du dashboard administrateur.
     *
     * @return array<string,int>
     */
    public function getStatistiques(): array
    {
        $sql = "SELECT
                    (SELECT COUNT(*) FROM Utilisateur WHERE est_valide = 1) AS utilisateurs,
                    (SELECT COUNT(*) FROM Utilisateur WHERE est_valide = 0) AS comptes_en_attente,
                    (SELECT COUNT(*) FROM Entreprise)                       AS entreprises,
                    (SELECT COUNT(*) FROM Etablissement)                    AS etablissements,
                    (SELECT COUNT(*) FROM Evenement)                        AS evenements,
                    (SELECT COUNT(*) FROM Offre)                            AS offres";

        $ligne = $this->connexionBdd->query($sql)->fetch(PDO::FETCH_ASSOC) ?: [];

        $statistiques = [];
        foreach (self::CLES_STATISTIQUES as $cle) {
            $statistiques[$cle] = (int) ($ligne[$cle] ?? 0);
        }

        return $statistiques;
    }
}