<?php
//Fichier : modele/Realisateur.class.php
//Rôle : la classe Realisateur représente les realisateurs de l'application
//dernière mise à jour : .... par Typhaine Guiheux 

//Import des fichiers nécessaire 

class Realisateur
{

    //-------------------------------------------------------------------------
    //--------------------- Attributs privés de la classe ---------------------
    //-------------------------------------------------------------------------

    private $id; //Identifiant du realisateur (numéro automatique dans la BDD)
    private $nom; //Nom du realisateur
    private $prenom; //Prénom du realisateur
    private $date_naissance; //Date de naissance du realisateur
    private $pays_naissance; //Pays de naissance du realisateur qui est lui meme un objet Pays
    private $nb_contenu; //Le nombre de contenu que realisateur a realisé

    //-------------------------------------------------------------------------
    //-------------------------- Constructeur ---------------------------------
    //-------------------------------------------------------------------------

    public function __construct($id, $nom, $prenom, $date_naissance, $pays_naissance, $nb_contenu)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->date_naissance = $date_naissance;
        $this->pays_naissance = $pays_naissance;
        $this->nb_contenu = $nb_contenu;
    }

    //-------------------------------------------------------------------------
    //------------------------ Getters et Setters -----------------------------
    //-------------------------------------------------------------------------

    public function getIdRealisateur()
    {
        return $this->id;
    }

    public function setIdRealisateur($value)
    {
        $this->id = $value;
    }

    public function getNomRealisateur()
    {
        return $this->nom;
    }

    public function setNomRealisateur($value)
    {
        $this->nom = $value;
    }

    public function getPrenomRealisateur()
    {
        return $this->prenom;
    }

    public function setPrenomRealisateur($value)
    {
        $this->prenom = $value;
    }

    public function getDateNaissanceRealisateur()
    {
        return $this->date_naissance;
    }

    public function setDateNaissanceRealisateur($value)
    {
        $this->date_naissance = $value;
    }

    public function getPaysNaissanceRealisateur()
    {
        return $this->pays_naissance;
    }

    public function setPaysNaissanceRealisateur($value)
    {
        $this->pays_naissance = $value;
    }

    public function getNombreContenuRealisateur()
    {
        return $this->nb_contenu;
    }

    public function setNombreContenuRealisateur($value)
    {
        $this->nb_contenu = $value;
    }

    // ------------------------------------------------------------------------------------------------------
    // -------------------------------------- Méthodes d'instances ------------------------------------------
    // ------------------------------------------------------------------------------------------------------

    public function toString()
    {
        $msg  = 'Id : ' . $this->getIdRealisateur() . '<br>';
        $msg .= 'Nom : ' . $this->getNomRealisateur() . '<br>';
        $msg .= 'Prénom : ' . $this->getPrenomRealisateur() . '<br>';
        $msg .= 'Date de naissance : ' . $this->getDateNaissanceRealisateur() . '<br>';
        $msg .= 'Pays de naissance : ' . $this->getPaysNaissanceRealisateur() . '<br>';
        $msg .= 'Nombre total de contenu réalisé: ' . $this->getNombreContenuRealisateur() . '<br>';
        return $msg;
    }
}
