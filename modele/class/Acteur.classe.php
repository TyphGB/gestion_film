<?php
//Fichier : modele/Acteur.class.php
//Rôle : la classe Acteur représente les acteurs de l'application
//dernière mise à jour : .... par Typhaine Guiheux 

//Import des fichiers nécessaire 
include_once('Personne.classe.php');

class Acteur extends Personne //Hérite de la classe Personne
{

    //-------------------------------------------------------------------------
    //--------------------- Attributs privés de la classe ---------------------
    //-------------------------------------------------------------------------

    private $nb_roles; //Le nombre de role que l'acteur a incarnée

    //-------------------------------------------------------------------------
    //-------------------------- Constructeur ---------------------------------
    //-------------------------------------------------------------------------

    public function __construct($id, $nom, $prenom, $date_naissance, $pays_naissance, $nb_roles)
    {
        parent::__construct($id, $nom, $prenom, $date_naissance, $pays_naissance);
        $this->nb_roles = $nb_roles;
    }

    //-------------------------------------------------------------------------
    //------------------------ Getters et Setters -----------------------------
    //-------------------------------------------------------------------------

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
        $msg = parent::toString();
        $msg .= 'Nombre total de rôle: ' . $this->getNombreRoleActeur() . '<br>';
        return $msg;
    }
}
