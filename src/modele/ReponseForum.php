<?php
class ReponseForum
{
    private $id_reponse;
    private $contenu;
    private $date_heure_reponse;
    private $ref_post;
    private $ref_utilisateur;
    // Réponse à laquelle celle-ci répond (null = réponse directe à la publication)
    private $ref_reponse_parent;
    // Infos de l'auteur (remplies quand on lit une réponse depuis la BDD)
    private $nom_auteur;
    private $prenom_auteur;

    /**
     * @param $id_reponse
     * @param $ref_post
     * @param $contenu
     * @param $date_heure_reponse
     * @param $ref_utilisateur
     * @param $nom_auteur
     * @param $prenom_auteur
     * @param $ref_reponse_parent
     */
    public function __construct($id_reponse, $ref_post, $contenu, $date_heure_reponse, $ref_utilisateur, $nom_auteur = null, $prenom_auteur = null, $ref_reponse_parent = null)
    {
        $this->id_reponse = $id_reponse;
        $this->ref_post = $ref_post;
        $this->contenu = $contenu;
        $this->date_heure_reponse = $date_heure_reponse;
        $this->ref_utilisateur = $ref_utilisateur;
        $this->nom_auteur = $nom_auteur;
        $this->prenom_auteur = $prenom_auteur;
        $this->ref_reponse_parent = $ref_reponse_parent;
    }

    public function getIdReponse()
    {
        return $this->id_reponse;
    }

    public function setIdReponse($id_reponse): void
    {
        $this->id_reponse = $id_reponse;
    }

    public function getRefUtilisateur()
    {
        return $this->ref_utilisateur;
    }

    public function setRefUtilisateur($ref_utilisateur): void
    {
        $this->ref_utilisateur = $ref_utilisateur;
    }

    public function getRefPost()
    {
        return $this->ref_post;
    }

    public function setRefPost($ref_post): void
    {
        $this->ref_post = $ref_post;
    }

    public function getRefReponseParent()
    {
        return $this->ref_reponse_parent;
    }

    public function setRefReponseParent($ref_reponse_parent): void
    {
        $this->ref_reponse_parent = $ref_reponse_parent;
    }

    public function getDateHeureReponse()
    {
        return $this->date_heure_reponse;
    }

    public function setDateHeureReponse($date_heure_reponse): void
    {
        $this->date_heure_reponse = $date_heure_reponse;
    }

    public function getContenu()
    {
        return $this->contenu;
    }

    public function setContenu($contenu): void
    {
        $this->contenu = $contenu;
    }

    public function getNomAuteur()
    {
        return $this->nom_auteur;
    }

    public function getPrenomAuteur()
    {
        return $this->prenom_auteur;
    }

}
