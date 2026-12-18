<?php
//Fichier : modele/Personne.class.php
//Rôle : la classe Personne représente les personnes de l'application
//dernière mise à jour : .... par Typhaine Guiheux 

//Import des fichiers nécessaire 

class Personne
{

    //-------------------------------------------------------------------------
    //--------------------- Attributs privés de la classe ---------------------
    //-------------------------------------------------------------------------

    private $id; //Identifiant de la personne (numéro automatique dans la BDD)
    private $nom; //Nom de la personne
    private $prenom; //Prénom de la personne
    private $date_naissance; //Date de naissance de la personne
    private $pays_naissance; //Pays de naissance de la personne qui est lui meme un objet Pays

    //-------------------------------------------------------------------------
    //-------------------------- Constructeur ---------------------------------
    //-------------------------------------------------------------------------

    public function __construct($id, $nom, $prenom, $date_naissance, $pays_naissance)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->date_naissance = $date_naissance;
        $this->pays_naissance = $pays_naissance;
    }

    //-------------------------------------------------------------------------
    //------------------------ Getters et Setters -----------------------------
    //-------------------------------------------------------------------------

    public function getIdPersonne()
    {
        return $this->id;
    }

    public function setIdPersonne($value)
    {
        $this->id = $value;
    }

    public function getNomPersonne()
    {
        return $this->nom;
    }

    public function setNomPersonne($value)
    {
        $this->nom = $value;
    }

    public function getPrenomPersonne()
    {
        return $this->prenom;
    }

    public function setPrenomPersonne($value)
    {
        $this->prenom = $value;
    }

    public function getDateNaissancePersonne()
    {
        return $this->date_naissance;
    }

    public function setDateNaissancePersonne($value)
    {
        $this->date_naissance = $value;
    }

    public function getPaysNaissancePersonne()
    {
        return $this->pays_naissance;
    }

    public function setPaysNaissancePersonne($value)
    {
        $this->pays_naissance = $value;
    }

    // ------------------------------------------------------------------------------------------------------
    // -------------------------------------- Méthodes d'instances ------------------------------------------
    // ------------------------------------------------------------------------------------------------------

    public function toString()
    {
        $msg  = 'Id : ' . $this->getIdPersonne() . '<br>';
        $msg .= 'Nom : ' . $this->getNomPersonne() . '<br>';
        $msg .= 'Prénom : ' . $this->getPrenomPersonne() . '<br>';
        $msg .= 'Date de naissance : ' . $this->getDateNaissancePersonne() . '<br>';
        $msg .= 'Pays de naissance : ' . $this->getPaysNaissancePersonne() . '<br>';
        return $msg;
    }
}
