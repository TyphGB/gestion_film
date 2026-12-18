<?php
// Projet gestion film
// fichier : modele/Acteur.test.php
// Rôle : test de la classe Acteur.class.php
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Test de la classe Acteur</title>
    <style type="text/css">
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: small;
        }
    </style>
</head>

<body>

    <h1>Test du constructeur</h1>
    <?php
    //Import de la classe Acteur
    include_once('../class/Acteur.classe.php');

    $test_acteur = new Acteur(1, "Prenom d'acteur", "Prenom de l'acteur", '2001-12-12', 'test du pays', 5);
    echo $test_acteur->toString();


    ?>

    <br>
    <h1>Test des setters et getters</h1>
    <?php
    $test_acteur->setIdPersonne(1);
    $test_acteur->setNomPersonne('Test des setter');
    $test_acteur->setPrenomPersonne('Test des setter');
    $test_acteur->setDateNaissancePersonne('2026-12-17');
    $test_acteur->setPaysNaissancePersonne('Test des setter');
    $test_acteur->setNombreRoleActeur(8);

    echo $test_acteur->toString();
    ?>