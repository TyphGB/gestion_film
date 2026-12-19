<?php
//Fichier : modele/Contenu.class.php
//Rôle : la classe Contenu représente les contenus de l'application
//dernière mise à jour : .... par Typhaine Guiheux 

//Import des fichiers nécessaire 

class Contenu
{

    //-------------------------------------------------------------------------
    //--------------------- Attributs privés de la classe ---------------------
    //-------------------------------------------------------------------------

    private $id; //Identifiant du contenu (numéro automatique dans la BDD)
    private $titre; //Titre du contenu 
    private $duree; //Duree du contenu 
    private $annee_sortie; //annee de sortie du contenu 
    private $budget; //Budget investie dans le contenu 
    private $contenu_precedent; //Le contenu qui est avant donc celui actuel est la suite 
    private $scenariste; //Le scénariste qui a ecrit le contenu qui est lui même un objet Scenariste
    private $realisateur; //Le réalisateur qui a realiser le contenu qui est lui même un objet Realisateur
    private $langue; //Langue dans lequel le contenu est vue ou pense être vue 
    private $type_contenu; //Le type du contenu normalement toujours en contenu 

    //-------------------------------------------------------------------------
    //-------------------------- Constructeur ---------------------------------
    //-------------------------------------------------------------------------

    public function __construct($id, $titre, $duree, $annee_sortie, $budget, $contenu_precedent, $scenariste, $realisateur, $langue)
    {
        $this->id = $id;
        $this->titre = $titre;
        $this->duree = $duree;
        $this->annee_sortie = $annee_sortie;
        $this->budget = $budget;
        $this->contenu_precedent = $contenu_precedent;
        $this->scenariste = $scenariste;
        $this->realisateur = $realisateur;
        $this->langue = $langue;
        $this->type_contenu = '';
    }

    //-------------------------------------------------------------------------
    //------------------------ Getters et Setters -----------------------------
    //-------------------------------------------------------------------------

    public function getIdContenu()
    {
        return $this->id;
    }

    public function setIdContenu($value)
    {
        $this->id = $value;
    }

    public function getTitreContenu()
    {
        return $this->titre;
    }

    public function setTitreContenu($value)
    {
        $this->titre = $value;
    }

    public function getDureeContenu()
    {
        return $this->duree;
    }

    public function setDureeContenu($value)
    {
        $this->duree = $value;
    }

    public function getAnneeSortieContenu()
    {
        return $this->annee_sortie;
    }

    public function setAnneeSortieContenu($value)
    {
        $this->annee_sortie = $value;
    }

    public function getBudgetContenu()
    {
        return $this->budget;
    }

    public function setBudgetContenu($value)
    {
        $this->budget = $value;
    }

    public function getContenuAvantContenu()
    {
        return $this->contenu_precedent;
    }

    public function setContenuAvantContenu($value)
    {
        $this->contenu_precedent = $value;
    }

    public function getScenaristeContenu()
    {
        return $this->scenariste;
    }

    public function setScenaristeContenu($value)
    {
        $this->scenariste = $value;
    }

    public function getRealisateurContenu()
    {
        return $this->realisateur;
    }

    public function setRealisateurContenu($value)
    {
        $this->realisateur = $value;
    }

    public function getLangueContenu()
    {
        return $this->langue;
    }

    public function setLangueContenu($value)
    {
        $this->langue = $value;
    }

    public function getTypeContenuContenu()
    {
        return $this->type_contenu;
    }

    public function setTypeContenuContenu($value)
    {
        $this->type_contenu = $value;
    }

    // ------------------------------------------------------------------------------------------------------
    // -------------------------------------- Méthodes d'instances ------------------------------------------
    // ------------------------------------------------------------------------------------------------------

    public function toString()
    {
        $msg  = 'Id : ' . $this->getIdContenu() . '<br>';
        $msg .= 'Titre : ' . $this->getTitreContenu() . '<br>';
        $msg .= 'Duree : ' . $this->getDureeContenu() . '<br>';
        $msg .= 'Année de sortie : ' . $this->getAnneeSortieContenu() . '<br>';
        $msg .= 'Budget : ' . $this->getBudgetContenu() . '<br>';
        $msg .= 'Contenu à regarder avant : ' . $this->getContenuAvantContenu() . '<br>';
        $msg .= 'Ecrit par : ' . $this->getScenaristeContenu() . '<br>';
        $msg .= 'Réalisé par : ' . $this->getRealisateurContenu() . '<br>';
        $msg .= 'Langue : ' . $this->getLangueContenu() . '<br>';
        $msg .= 'Type de contenu : ' . $this->getTypeContenuContenu() . '<br>';
        return $msg;
    }
}
