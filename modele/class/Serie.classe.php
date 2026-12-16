<?php
//Fichier : modele/Serie.class.php
//Rôle : la classe Serie représente les series de l'application
//dernière mise à jour : .... par Typhaine Guiheux 

//Import des fichiers nécessaire 

class Serie
{

    //-------------------------------------------------------------------------
    //--------------------- Attributs privés de la classe ---------------------
    //-------------------------------------------------------------------------

    private $id; //Identifiant du série (numéro automatique dans la BDD)
    private $nom; //Nom de la série 
    private $duree_total; //Duree total de la série
    private $nb_episodes; //nombre d'épisode de la série
    private $budget_total; //Budget total investie dans la série 
    private $scenariste; //Le scénariste qui a ecrit le série qui est lui même un objet Scenariste
    private $realisateur; //Le réalisateur qui a realiser le série qui est lui même un objet Realisateur
    private $genre; //Le genre qui définit le série qui est lui même un objet Genre 
    private $langue; //Langue dans lequel le série est vue ou pense être vue 
    private $type_contenu; //Le type du contenu normalement toujours en série 
    private $synopsis; //Le synopsis du série
    private $affiche; //Stocke l'url pour mettre l'image
    private $avis; //L'avis du série qui est lui même un objet Avis

    //-------------------------------------------------------------------------
    //-------------------------- Constructeur ---------------------------------
    //-------------------------------------------------------------------------

    public function __construct($id, $nom, $duree_total, $nb_episodes, $budget_total, $scenariste, $realisateur, $genre, $langue, $synopsis, $affiche, $avis)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->duree_total = $duree_total;
        $this->nb_episodes = $nb_episodes;
        $this->budget_total = $budget_total;
        $this->scenariste = $scenariste;
        $this->realisateur = $realisateur;
        $this->genre = $genre;
        $this->langue = $langue;
        $this->type_contenu = 'Serie';
        $this->synopsis = $synopsis;
        $this->affiche = $affiche;
        $this->avis = $avis;
    }

    //-------------------------------------------------------------------------
    //------------------------ Getters et Setters -----------------------------
    //-------------------------------------------------------------------------

    public function getIdSerie()
    {
        return $this->id;
    }

    public function setIdSerie($value)
    {
        $this->id = $value;
    }

    public function getNomSerie()
    {
        return $this->nom;
    }

    public function setNomSerie($value)
    {
        $this->nom = $value;
    }

    public function getDureeTotalSerie()
    {
        return $this->duree_total;
    }

    public function setDureeTotalSerie($value)
    {
        $this->duree_total = $value;
    }

    public function getNbepisodeSerie()
    {
        return $this->nb_episodes;
    }

    public function setNbepisodeSerie($value)
    {
        $this->nb_episodes = $value;
    }

    public function getBudgetTotalSerie()
    {
        return $this->budget_total;
    }

    public function setBudgetTotalSerie($value)
    {
        $this->budget_total = $value;
    }

    public function getScenaristeSerie()
    {
        return $this->scenariste;
    }

    public function setScenaristeSerie($value)
    {
        $this->scenariste = $value;
    }

    public function getRealisateurSerie()
    {
        return $this->realisateur;
    }

    public function setRealisateurSerie($value)
    {
        $this->realisateur = $value;
    }

    public function getGenreSerie()
    {
        return $this->genre;
    }

    public function setGenreSerie($value)
    {
        $this->genre = $value;
    }

    public function getLangueSerie()
    {
        return $this->langue;
    }

    public function setLangueSerie($value)
    {
        $this->langue = $value;
    }

    public function getTypeContenuSerie()
    {
        return $this->type_contenu;
    }

    public function setTypeContenuSerie($value)
    {
        $this->type_contenu = $value;
    }

    public function getSynospisSerie()
    {
        return $this->synopsis;
    }

    public function setSynospisSerie($value)
    {
        $this->synopsis = $value;
    }

    public function getAfficheSerie()
    {
        return $this->affiche;
    }

    public function setAfficheSerie($value)
    {
        $this->affiche = $value;
    }

    public function getAvisSerie()
    {
        return $this->avis;
    }

    public function setAvisSerie($value)
    {
        $this->avis = $value;
    }

    // ------------------------------------------------------------------------------------------------------
    // -------------------------------------- Méthodes d'instances ------------------------------------------
    // ------------------------------------------------------------------------------------------------------

    public function toString()
    {
        $msg  = 'Id : ' . $this->getIdSerie() . '<br>';
        $msg .= 'Nom : ' . $this->getNomSerie() . '<br>';
        $msg .= 'Duree total : ' . $this->getDureeTotalSerie() . '<br>';
        $msg .= "Nombre d'épisode : " . $this->getNbepisodeSerie() . '<br>';
        $msg .= 'Budget total : ' . $this->getBudgetTotalSerie() . '<br>';
        $msg .= 'Ecrit par : ' . $this->getScenaristeSerie() . '<br>';
        $msg .= 'Réalisé par : ' . $this->getRealisateurSerie() . '<br>';
        $msg .= 'Genre : ' . $this->getGenreSerie() . '<br>';
        $msg .= 'Langue : ' . $this->getLangueSerie() . '<br>';
        $msg .= 'Type de contenu : ' . $this->getTypeContenuSerie() . '<br>';
        $msg .= 'Synopsis : ' . $this->getSynospisSerie() . '<br>';
        $msg .= "URL de l'affiche : " . $this->getAfficheSerie() . '<br>';
        $msg .= 'Avis du Serie : ' . $this->getAvisSerie() . '<br>';
        return $msg;
    }
}
