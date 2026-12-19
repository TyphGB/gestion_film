<?php
//Fichier : modele/Film.class.php
//Rôle : la classe Film représente les films de l'application
//dernière mise à jour : .... par Typhaine Guiheux 

//Import des fichiers nécessaire 
include_once('Contenu.classe.php');

class Film extends Contenu
{

    //-------------------------------------------------------------------------
    //--------------------- Attributs privés de la classe ---------------------
    //-------------------------------------------------------------------------

    private $genre; // Le genre du film
    private $synopsis; //Le synopsis du film
    private $affiche; //Stocke l'url pour mettre l'image
    private $avis; //L'avis du film qui est lui même un objet Avis

    //-------------------------------------------------------------------------
    //-------------------------- Constructeur ---------------------------------
    //-------------------------------------------------------------------------

    public function __construct($id, $titre, $duree, $annee_sortie, $budget, $contenu_avant, $scenariste, $realisateur, $langue, $genre, $synopsis, $affiche, $avis)
    {
        parent::__construct($id, $titre, $duree, $annee_sortie, $budget, $contenu_avant, $scenariste, $realisateur, $langue);
        $this->genre = $genre;
        $this->synopsis = $synopsis;
        $this->affiche = $affiche;
        $this->avis = $avis;
    }

    //-------------------------------------------------------------------------
    //------------------------ Getters et Setters -----------------------------
    //-------------------------------------------------------------------------

    public function getGenreFilm()
    {
        return $this->genre;
    }

    public function setGenreFilm($value)
    {
        $this->genre = $value;
    }

    public function getSynospisFilm()
    {
        return $this->synopsis;
    }

    public function setSynospisFilm($value)
    {
        $this->synopsis = $value;
    }

    public function getAfficheFilm()
    {
        return $this->affiche;
    }

    public function setAfficheFilm($value)
    {
        $this->affiche = $value;
    }

    public function getAvisFilm()
    {
        return $this->avis;
    }

    public function setAvisFilm($value)
    {
        $this->avis = $value;
    }

    // ------------------------------------------------------------------------------------------------------
    // -------------------------------------- Méthodes d'instances ------------------------------------------
    // ------------------------------------------------------------------------------------------------------

    public function toString()
    {
        $msg = parent::toString();
        $msg .= 'Genre : ' . $this->getGenreFilm() . '<br>';
        $msg .= 'Synopsis : ' . $this->getSynospisFilm() . '<br>';
        $msg .= "URL de l'affiche : " . $this->getAfficheFilm() . '<br>';
        $msg .= 'Avis du film : ' . $this->getAvisFilm() . '<br>';
        return $msg;
    }
}
