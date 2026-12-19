<?php
//Fichier : modele/Avis.class.php
//Rôle : la classe Avis représente les avis de l'application
//dernière mise à jour : .... par Typhaine Guiheux 

//Import des fichiers nécessaire 

class Avis
{

    //-------------------------------------------------------------------------
    //--------------------- Attributs privés de la classe ---------------------
    //-------------------------------------------------------------------------

    private $id; //Identifiant de l'avis (numéro automatique dans la BDD)
    private $note; //Note de l'avis
    private $commentaire; //Commentaire de l'avis


    //-------------------------------------------------------------------------
    //-------------------------- Constructeur ---------------------------------
    //-------------------------------------------------------------------------

    public function __construct($id, $note, $commentaire)
    {
        $this->id = $id;
        $this->note = $note;
        $this->commentaire = $commentaire;
    }

    //-------------------------------------------------------------------------
    //------------------------ Getters et Setters -----------------------------
    //-------------------------------------------------------------------------

    public function getIdAvis()
    {
        return $this->id;
    }

    public function setIdAvis($value)
    {
        $this->id = $value;
    }

    public function getNoteAvis()
    {
        return $this->note;
    }

    public function setNoteAvis($value)
    {
        $this->note = $value;
    }

    public function getCommentaireAvis()
    {
        return $this->commentaire;
    }

    public function setCommentaireAvis($value)
    {
        $this->commentaire = $value;
    }


    // ------------------------------------------------------------------------------------------------------
    // -------------------------------------- Méthodes d'instances ------------------------------------------
    // ------------------------------------------------------------------------------------------------------

    public function toString()
    {
        $msg  = 'Id : ' . $this->getIdAvis() . '<br>';
        $msg .= 'Note donnée : ' . $this->getNoteAvis() . '<br>';
        $msg .= 'Commentaire : ' . $this->getCommentaireAvis() . '<br>';
        return $msg;
    }
}
