<?php
//Fichier : modele/pays.class.php
//Rôle : la classe Pays représente les pays du monde
//dernière mise à jour : .... par Typhaine Guiheux 

//Import des fichiers nécessaire 

class Pays
{

    //-------------------------------------------------------------------------
    //--------------------- Attributs privés de la classe ---------------------
    //-------------------------------------------------------------------------

    private $id; //Identifiant du pays (numéro automatique dans la BDD)
    private $nom; //Nom du pays
    private $capitale; //Capitale du pays

    //-------------------------------------------------------------------------
    //-------------------------- Constructeur ---------------------------------
    //-------------------------------------------------------------------------

    public function __construct($id, $nom, $capitale)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->capitale = $capitale;
    }

    //-------------------------------------------------------------------------
    //------------------------ Getters et Setters -----------------------------
    //-------------------------------------------------------------------------

    public function getIdPays()
    {
        return $this->id;
    }

    public function setIdPays($value)
    {
        $this->id = $value;
    }

    public function getNomPays()
    {
        return $this->nom;
    }

    public function setNomPays($value)
    {
        $this->nom = $value;
    }

    public function getCapitalePays()
    {
        return $this->capitale;
    }

    public function setCapitalePays($value)
    {
        $this->capitale = $value;
    }

    // ------------------------------------------------------------------------------------------------------
    // -------------------------------------- Méthodes d'instances ------------------------------------------
    // ------------------------------------------------------------------------------------------------------

    public function toString()
    {
        $msg  = 'Id : ' . $this->getIdPays() . '<br>';
        $msg .= 'Nom : ' . $this->getNomPays() . '<br>';
        $msg .= 'Description : ' . $this->getCapitalePays() . '<br>';
        return $msg;
    }
}
