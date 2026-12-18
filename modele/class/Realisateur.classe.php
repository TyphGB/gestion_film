<?php
//Fichier : modele/Realisateur.class.php
//Rôle : la classe Realisateur représente les realisateurs de l'application
//dernière mise à jour : .... par Typhaine Guiheux 

//Import des fichiers nécessaire 
include_once('Personne.classe.php');

class Realisateur extends Personne //Hérite de la classe Personne
{

    //-------------------------------------------------------------------------
    //--------------------- Attributs privés de la classe ---------------------
    //-------------------------------------------------------------------------

    private $nb_contenu; //Le nombre de contenu que realisateur a realisé

    //-------------------------------------------------------------------------
    //-------------------------- Constructeur ---------------------------------
    //-------------------------------------------------------------------------

    public function __construct($id, $nom, $prenom, $date_naissance, $pays_naissance, $nb_contenu)
    {
        //Utilise le contructeur de la classe mère
        parent::__construct($id, $nom, $prenom, $date_naissance, $pays_naissance);
        $this->nb_contenu = $nb_contenu;
    }

    //-------------------------------------------------------------------------
    //------------------------ Getters et Setters -----------------------------
    //-------------------------------------------------------------------------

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
        $msg = parent::toString();
        $msg .= 'Nombre total de contenu réalisé: ' . $this->getNombreContenuRealisateur() . '<br>';
        return $msg;
    }
}
