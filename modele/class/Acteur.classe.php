<?php
//Fichier : modele/Acteur.class.php
//Rôle : la classe Acteur représente les acteurs de l'application
//dernière mise à jour : .... par Typhaine Guiheux 

//Import des fichiers nécessaire 

class Acteur
{

    //-------------------------------------------------------------------------
    //--------------------- Attributs privés de la classe ---------------------
    //-------------------------------------------------------------------------

    private $id; //Identifiant de l'acteur (numéro automatique dans la BDD)
    private $nom; //Nom de l'acteur 
    private $prenom; //Prénom de l'acteur
    private $date_naissance; //Date de naissance de l'acteur
    private $pays_naissance; //Pays de naissance de l'acteur qui est lui meme un objet Pays
    private $nb_roles; //Le nombre de role que l'acteur a incarnée

    //-------------------------------------------------------------------------
    //-------------------------- Constructeur ---------------------------------
    //-------------------------------------------------------------------------

    public function __construct($id, $nom, $prenom, $date_naissance, $pays_naissance, $nb_roles)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->date_naissance = $date_naissance;
        $this->pays_naissance = $pays_naissance;
        $this->nb_roles = $nb_roles;
    }

    //-------------------------------------------------------------------------
    //------------------------ Getters et Setters -----------------------------
    //-------------------------------------------------------------------------

    public function getIdActeur()
    {
        return $this->id;
    }

    public function setIdActeur($value)
    {
        $this->id = $value;
    }

    public function getNomActeur()
    {
        return $this->nom;
    }

    public function setNomActeur($value)
    {
        $this->nom = $value;
    }

    public function getPrenomActeur()
    {
        return $this->prenom;
    }

    public function setPrenomActeur($value)
    {
        $this->prenom = $value;
    }

    public function getDateNaissanceActeur()
    {
        return $this->date_naissance;
    }

    public function setDateNaissanceActeur($value)
    {
        $this->date_naissance = $value;
    }

    public function getPaysNaissanceActeur()
    {
        return $this->pays_naissance;
    }

    public function setPaysNaissanceActeur($value)
    {
        $this->pays_naissance = $value;
    }

    public function getNombreRoleActeur()
    {
        return $this->nb_roles;
    }

    public function setNombreRoleActeur($value)
    {
        $this->nb_roles = $value;
    }

    // ------------------------------------------------------------------------------------------------------
    // -------------------------------------- Méthodes d'instances ------------------------------------------
    // ------------------------------------------------------------------------------------------------------

    public function toString()
    {
        $msg  = 'Id : ' . $this->getIdActeur() . '<br>';
        $msg .= 'Nom : ' . $this->getNomActeur() . '<br>';
        $msg .= 'Prénom : ' . $this->getPrenomActeur() . '<br>';
        $msg .= 'Date de naissance : ' . $this->getDateNaissanceActeur() . '<br>';
        $msg .= 'Pays de naissance : ' . $this->getPaysNaissanceActeur() . '<br>';
        $msg .= 'Nombre total de rôle: ' . $this->getNombreRoleActeur() . '<br>';
        return $msg;
    }
}
