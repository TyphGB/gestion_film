<?php
//Fichier : modele/Episode.class.php
//Rôle : la classe Episode représente les épisodes de l'application
//dernière mise à jour : .... par Typhaine Guiheux 

//Import des fichiers nécessaire 
include_once('Contenu.classe.php');

class Episode extends Contenu //Hérite de la classe Contenu
{

    //-------------------------------------------------------------------------
    //--------------------- Attributs privés de la classe ---------------------
    //-------------------------------------------------------------------------

    private $numero; //Le numéro de l'épisode
    private $saison; //La saison de l'épisode

    //-------------------------------------------------------------------------
    //-------------------------- Constructeur ---------------------------------
    //-------------------------------------------------------------------------

    public function __construct($id, $titre, $duree, $annee_sortie, $budget, $contenu_avant, $scenariste, $realisateur, $langue, $numero, $saison)
    {
        parent::__construct($id, $titre, $duree, $annee_sortie, $budget, $contenu_avant, $scenariste, $realisateur, $langue);
        $this->numero = $numero;
        $this->saison = $saison;
    }

    //-------------------------------------------------------------------------
    //------------------------ Getters et Setters -----------------------------
    //-------------------------------------------------------------------------

    public function getNumeroEpisode()
    {
        return $this->numero;
    }

    public function setNumeroEpisode($value)
    {
        $this->numero = $value;
    }

    public function getSaisonEpisode()
    {
        return $this->saison;
    }

    public function setSaisonEpisode($value)
    {
        $this->saison = $value;
    }

    // ------------------------------------------------------------------------------------------------------
    // -------------------------------------- Méthodes d'instances ------------------------------------------
    // ------------------------------------------------------------------------------------------------------

    public function toString()
    {
        $msg = parent::toString();
        $msg .= 'Numero : ' . $this->getNumeroEpisode() . '<br>';
        $msg .= 'Affichage de la saison : ' . $this->getSaisonEpisode() . '<br>';
        return $msg;
    }
}
