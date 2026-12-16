<?php
//Fichier : modele/Film.class.php
//Rôle : la classe Film représente les films de l'application
//dernière mise à jour : .... par Typhaine Guiheux 

//Import des fichiers nécessaire 

class Film
{

    //-------------------------------------------------------------------------
    //--------------------- Attributs privés de la classe ---------------------
    //-------------------------------------------------------------------------

    private $id; //Identifiant du film (numéro automatique dans la BDD)
    private $titre; //Titre du film 
    private $duree; //Duree du film 
    private $annee_sortie; //annee de sortie du film 
    private $budget; //Budget investie dans le film 
    private $film_avant; //Le film qui est avant donc celui actuel est la suite 
    private $scenariste; //Le scénariste qui a ecrit le film qui est lui même un objet Scenariste
    private $realisateur; //Le réalisateur qui a realiser le film qui est lui même un objet Realisateur
    private $genre; //Le genre qui définit le film qui est lui même un objet Genre 
    private $langue; //Langue dans lequel le film est vue ou pense être vue 
    private $type_contenu; //Le type du contenu normalement toujours en film 
    private $synopsis; //Le synopsis du film
    private $affiche; //Stocke l'url pour mettre l'image
    private $avis; //L'avis du film qui est lui même un objet Avis

    //-------------------------------------------------------------------------
    //-------------------------- Constructeur ---------------------------------
    //-------------------------------------------------------------------------

    public function __construct($id, $titre, $duree, $annee_sortie, $budget, $film_avant, $scenariste, $realisateur, $genre, $langue, $synopsis, $affiche, $avis)
    {
        $this->id = $id;
        $this->titre = $titre;
        $this->duree = $duree;
        $this->annee_sortie = $annee_sortie;
        $this->budget = $budget;
        $this->film_avant = $film_avant;
        $this->scenariste = $scenariste;
        $this->realisateur = $realisateur;
        $this->genre = $genre;
        $this->langue = $langue;
        $this->type_contenu = 'Film';
        $this->synopsis = $synopsis;
        $this->affiche = $affiche;
        $this->avis = $avis;
    }

    //-------------------------------------------------------------------------
    //------------------------ Getters et Setters -----------------------------
    //-------------------------------------------------------------------------

    public function getIdFilm()
    {
        return $this->id;
    }

    public function setIdFilm($value)
    {
        $this->id = $value;
    }

    public function getTitreFilm()
    {
        return $this->titre;
    }

    public function setTitreFilm($value)
    {
        $this->titre = $value;
    }

    public function getDureeFilm()
    {
        return $this->duree;
    }

    public function setDureeFilm($value)
    {
        $this->duree = $value;
    }

    public function getAnneeSortieFilm()
    {
        return $this->annee_sortie;
    }

    public function setAnneeSortieFilm($value)
    {
        $this->annee_sortie = $value;
    }

    public function getBudgetFilm()
    {
        return $this->budget;
    }

    public function setBudgetFilm($value)
    {
        $this->budget = $value;
    }

    public function getFilmAvantFilm()
    {
        return $this->film_avant;
    }

    public function setFilmAvantFilm($value)
    {
        $this->film_avant = $value;
    }

    public function getScenaristeFilm()
    {
        return $this->scenariste;
    }

    public function setScenaristeFilm($value)
    {
        $this->scenariste = $value;
    }

    public function getRealisateurFilm()
    {
        return $this->realisateur;
    }

    public function setRealisateurFilm($value)
    {
        $this->realisateur = $value;
    }

    public function getGenreFilm()
    {
        return $this->genre;
    }

    public function setGenreFilm($value)
    {
        $this->genre = $value;
    }

    public function getLangueFilm()
    {
        return $this->langue;
    }

    public function setLangueFilm($value)
    {
        $this->langue = $value;
    }

    public function getTypeContenuFilm()
    {
        return $this->type_contenu;
    }

    public function setTypeContenuFilm($value)
    {
        $this->type_contenu = $value;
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
        $msg  = 'Id : ' . $this->getIdFilm() . '<br>';
        $msg .= 'Titre : ' . $this->getTitreFilm() . '<br>';
        $msg .= 'Duree : ' . $this->getDureeFilm() . '<br>';
        $msg .= 'Année de sortie : ' . $this->getAnneeSortieFilm() . '<br>';
        $msg .= 'Budget : ' . $this->getBudgetFilm() . '<br>';
        $msg .= 'Film à regarder avant : ' . $this->getFilmAvantFilm() . '<br>';
        $msg .= 'Ecrit par : ' . $this->getScenaristeFilm() . '<br>';
        $msg .= 'Réalisé par : ' . $this->getRealisateurFilm() . '<br>';
        $msg .= 'Genre : ' . $this->getGenreFilm() . '<br>';
        $msg .= 'Langue : ' . $this->getLangueFilm() . '<br>';
        $msg .= 'Type de contenu : ' . $this->getTypeContenuFilm() . '<br>';
        $msg .= 'Synopsis : ' . $this->getSynospisFilm() . '<br>';
        $msg .= "URL de l'affiche : " . $this->getAfficheFilm() . '<br>';
        $msg .= 'Avis du film : ' . $this->getAvisFilm() . '<br>';
        return $msg;
    }
}
