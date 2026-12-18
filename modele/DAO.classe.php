<?php
//Fichier : modele/DAO.class.php 
//Rôle : fournit les méthodes d'accès à la bdd de façon sécurisé 
//modifié le 04/12/2026 par Typhaine Guiheux Bilcard

//Liste des méthodes : 

//__construct() : le constructeur crée la connexion $cnx à la base de données 
// __destruct() : le destructeur ferme la connexion $cnx avec la base de données
//METTRE LES AUTRES FONCTIONS 


//Inclusion des paramètres de l'application et des classes d'objets nécessaire 
include_once('parametre.php');


//début de la classe DAO (Data Access Objects)
class DAO
{
    //-------------------------------------------------------------------------
    //----------------- Membres privés de la classe ---------------------------
    //-------------------------------------------------------------------------

    private $cnx; // Chemin de la connexion à la base de données``


    //-------------------------------------------------------------------------
    //----------------- Constructeur et destructeur ---------------------------
    //-------------------------------------------------------------------------
    public function __construct()
    {
        global $DB_HOST, $DB_USER, $DB_PASSWORD, $DB_NAME;

        try {
            $this->cnx = new PDO(
                "mysql:host=" . $DB_HOST . ";dbname=" . $DB_NAME . ";charset=utf8",
                $DB_USER,
                $DB_PASSWORD
            );
            return true;
        } catch (Exception $ex) {
            echo ("Echec de la connexion à la base de données <br>");
            echo ("Erreur numero : " . $ex->getCode() . "<br>" . "Description : " . $ex->getMessage() . "<br>");
            echo ("PARAM_HOTE = " . $DB_HOST);
            return false;
        }
    } //Fin du constructeur

    public function __destruct()
    {
        //Ferme la connexion à MySQL : 
        unset($this->cnx);
    } //Fin du destructeur

    //-------------------------------------------------------------------------
    //--------------------- Méthodes d'instances ------------------------------
    //-------------------------------------------------------------------------


    //-------------------------------------------------------------------------
    //--------------------- Méthodes pour récupérer ---------------------------
    //-------------------------------------------------------------------------


    //-------------------------------------------------------------------------
    //--------------------- Méthodes pour modifier ----------------------------
    //-------------------------------------------------------------------------


    //-------------------------------------------------------------------------
    //--------------------- Méthodes pour ajouter ---------------------------
    //-------------------------------------------------------------------------


    //-------------------------------------------------------------------------
    //--------------------- Méthodes pour supprimer ---------------------------
    //-------------------------------------------------------------------------

}//Fin de la classe DAO
