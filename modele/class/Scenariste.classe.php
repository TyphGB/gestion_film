<?php
//Fichier : modele/Scenariste.class.php
//Rôle : la classe Scenariste représente les scenaristes de l'application
//dernière mise à jour : .... par Typhaine Guiheux 

//Import des fichiers nécessaire 
include_once('Personne.classe.php');

class Scenariste extends Personne //Hérite de la classe Personne
{

    //-------------------------------------------------------------------------
    //--------------------- Attributs privés de la classe ---------------------
    //-------------------------------------------------------------------------

    private $nb_contenu; //Le nombre de contenu que scenariste a écrit

    //-------------------------------------------------------------------------
    //-------------------------- Constructeur ---------------------------------
    //-------------------------------------------------------------------------

    public function __construct($id, $nom, $prenom, $date_naissance, $pays_naissance, $nb_contenu)
    {
        parent::__construct($id, $nom, $prenom, $date_naissance, $pays_naissance);
        $this->nb_contenu = $nb_contenu;
    }

    //-------------------------------------------------------------------------
    //------------------------ Getters et Setters -----------------------------
    //-------------------------------------------------------------------------

    public function getNombreContenuScenariste()
    {
        return $this->nb_contenu;
    }

    public function setNombreContenuScenariste($value)
    {
        $this->nb_contenu = $value;
    }

    // ------------------------------------------------------------------------------------------------------
    // -------------------------------------- Méthodes d'instances ------------------------------------------
    // ------------------------------------------------------------------------------------------------------

    public function toString()
    {
        $msg  = parent::toString();
        $msg .= 'Nombre total de contenu ecrit : ' . $this->getNombreContenuScenariste() . '<br>';
        return $msg;
    }
}
