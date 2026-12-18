<?php
//Fichier : modele/Saison.class.php
//Rôle : la classe Saison représente les saison de l'application
//dernière mise à jour : .... par Typhaine Guiheux 

//Import des fichiers nécessaire 

class Saison
{

    //-------------------------------------------------------------------------
    //--------------------- Attributs privés de la classe ---------------------
    //-------------------------------------------------------------------------

    private $id; //Identifiant de la saison (numéro automatique dans la BDD)
    private $nom; //Nom de la saison 
    private $numero; //Numéro de la saison
    private $serie; //identifiant de la série qui est lui même un objet Serie

    //-------------------------------------------------------------------------
    //-------------------------- Constructeur ---------------------------------
    //-------------------------------------------------------------------------

    public function __construct($id, $nom, $numero, $serie)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->numero = $numero;
        $this->serie = $serie;
    }

    //-------------------------------------------------------------------------
    //------------------------ Getters et Setters -----------------------------
    //-------------------------------------------------------------------------

    public function getIdSaison()
    {
        return $this->id;
    }

    public function setIdSaison($value)
    {
        $this->id = $value;
    }

    public function getNomSaison()
    {
        return $this->nom;
    }

    public function setNomSaison($value)
    {
        $this->nom = $value;
    }

    public function getNumeroSaison()
    {
        return $this->numero;
    }

    public function setNumeroSaison($value)
    {
        $this->numero = $value;
    }

    public function getSerieSaison()
    {
        return $this->serie;
    }

    public function setSerieSaison($value)
    {
        $this->serie = $value;
    }

    // ------------------------------------------------------------------------------------------------------
    // -------------------------------------- Méthodes d'instances ------------------------------------------
    // ------------------------------------------------------------------------------------------------------

    public function toString()
    {
        $msg  = 'Id : ' . $this->getIdSaison() . '<br>';
        $msg .= 'Nom : ' . $this->getNomSaison() . '<br>';
        $msg .= 'Numéro de la saison: ' . $this->getNumeroSaison() . '<br>';
        $msg .= "La serie : " . $this->getSerieSaison() . '<br>';
        return $msg;
    }
}
