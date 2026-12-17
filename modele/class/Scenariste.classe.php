<?php
//Fichier : modele/Scenariste.class.php
//Rôle : la classe Scenariste représente les scenaristes de l'application
//dernière mise à jour : .... par Typhaine Guiheux 

//Import des fichiers nécessaire 

class Scenariste
{

    //-------------------------------------------------------------------------
    //--------------------- Attributs privés de la classe ---------------------
    //-------------------------------------------------------------------------

    private $id; //Identifiant du scenariste (numéro automatique dans la BDD)
    private $nom; //Nom du scenariste
    private $prenom; //Prénom du scenariste
    private $date_naissance; //Date de naissance du scenariste
    private $pays_naissance; //Pays de naissance du scenariste qui est lui meme un objet Pays
    private $nb_contenu; //Le nombre de contenu que scenariste a écrit

    //-------------------------------------------------------------------------
    //-------------------------- Constructeur ---------------------------------
    //-------------------------------------------------------------------------

    public function __construct($id, $nom, $prenom, $date_naissance, $pays_naissance, $nb_contenu)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->date_naissance = $date_naissance;
        $this->pays_naissance = $pays_naissance;
        $this->nb_contenu = $nb_contenu;
    }

    //-------------------------------------------------------------------------
    //------------------------ Getters et Setters -----------------------------
    //-------------------------------------------------------------------------

    public function getIdScenariste()
    {
        return $this->id;
    }

    public function setIdScenariste($value)
    {
        $this->id = $value;
    }

    public function getNomScenariste()
    {
        return $this->nom;
    }

    public function setNomScenariste($value)
    {
        $this->nom = $value;
    }

    public function getPrenomScenariste()
    {
        return $this->prenom;
    }

    public function setPrenomScenariste($value)
    {
        $this->prenom = $value;
    }

    public function getDateNaissanceScenariste()
    {
        return $this->date_naissance;
    }

    public function setDateNaissanceScenariste($value)
    {
        $this->date_naissance = $value;
    }

    public function getPaysNaissanceScenariste()
    {
        return $this->pays_naissance;
    }

    public function setPaysNaissanceScenariste($value)
    {
        $this->pays_naissance = $value;
    }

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
        $msg  = 'Id : ' . $this->getIdScenariste() . '<br>';
        $msg .= 'Nom : ' . $this->getNomScenariste() . '<br>';
        $msg .= 'Prénom : ' . $this->getPrenomScenariste() . '<br>';
        $msg .= 'Date de naissance : ' . $this->getDateNaissanceScenariste() . '<br>';
        $msg .= 'Pays de naissance : ' . $this->getPaysNaissanceScenariste() . '<br>';
        $msg .= 'Nombre total de contenu ecrit : ' . $this->getNombreContenuScenariste() . '<br>';
        return $msg;
    }
}
