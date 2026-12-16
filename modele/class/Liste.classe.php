<?php
//Fichier : modele/Liste.class.php
//Rôle : la classe Liste représente les listes de l'application
//dernière mise à jour : .... par Typhaine Guiheux 

//Import des fichiers nécessaire 

class Liste
{

    //-------------------------------------------------------------------------
    //--------------------- Attributs privés de la classe ---------------------
    //-------------------------------------------------------------------------

    private $id; //Identifiant de la liste (numéro automatique dans la BDD)
    private $nom; //Nom de la liste 
    private $description; //Description de la liste

    //-------------------------------------------------------------------------
    //-------------------------- Constructeur ---------------------------------
    //-------------------------------------------------------------------------

    public function __construct($id, $nom, $description)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->description = $description;
    }

    //-------------------------------------------------------------------------
    //------------------------ Getters et Setters -----------------------------
    //-------------------------------------------------------------------------

    public function getIdListe()
    {
        return $this->id;
    }

    public function setIdListe($value)
    {
        $this->id = $value;
    }

    public function getNomListe()
    {
        return $this->nom;
    }

    public function setNomListe($value)
    {
        $this->nom = $value;
    }

    public function getDescriptionListe()
    {
        return $this->description;
    }

    public function setDescriptionListe($value)
    {
        $this->description = $value;
    }

    // ------------------------------------------------------------------------------------------------------
    // -------------------------------------- Méthodes d'instances ------------------------------------------
    // ------------------------------------------------------------------------------------------------------

    public function toString()
    {
        $msg  = 'Id : ' . $this->getIdListe() . '<br>';
        $msg .= 'Nom : ' . $this->getNomListe() . '<br>';
        $msg .= 'Description : ' . $this->getDescriptionListe() . '<br>';
        return $msg;
    }
}
