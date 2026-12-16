<?php
//Fichier : modele/Genre.class.php
//Rôle : la classe Genre représente les genres de l'application
//dernière mise à jour : .... par Typhaine Guiheux 

//Import des fichiers nécessaire 

class Genre
{

    //-------------------------------------------------------------------------
    //--------------------- Attributs privés de la classe ---------------------
    //-------------------------------------------------------------------------

    private $id; //Identifiant du genre (numéro automatique dans la BDD)
    private $libelle; //Libelle du genre

    //-------------------------------------------------------------------------
    //-------------------------- Constructeur ---------------------------------
    //-------------------------------------------------------------------------

    public function __construct($id, $libelle)
    {
        $this->id = $id;
        $this->libelle = $libelle;
    }

    //-------------------------------------------------------------------------
    //------------------------ Getters et Setters -----------------------------
    //-------------------------------------------------------------------------

    public function getIdGenre()
    {
        return $this->id;
    }

    public function setIdGenre($value)
    {
        $this->id = $value;
    }

    public function getLibelleGenre()
    {
        return $this->libelle;
    }

    public function setLibelleGenre($value)
    {
        $this->libelle = $value;
    }

    // ------------------------------------------------------------------------------------------------------
    // -------------------------------------- Méthodes d'instances ------------------------------------------
    // ------------------------------------------------------------------------------------------------------

    public function toString()
    {
        $msg  = 'Id : ' . $this->getIdGenre() . '<br>';
        $msg .= 'Libelle du genre : ' . $this->getLibelleGenre() . '<br>';
        return $msg;
    }
}
