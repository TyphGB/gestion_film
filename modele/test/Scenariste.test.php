<?php
// Projet gestion film
// fichier : modele/Scenariste.test.php
// Rôle : test de la classe Scenariste.class.php
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Test de la classe Scenariste</title>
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
    //Import de la classe Scenariste
    include_once('../class/Scenariste.classe.php');

    $test_scenariste = new Scenariste(1, "Prenom du scenariste", "Prenom du scénariste", '2001-12-12', 'test du pays', 5);
    echo $test_scenariste->toString();


    ?>

    <br>
    <h1>Test des setters et getters</h1>
    <?php
    $test_scenariste->setIdPersonne(1);
    $test_scenariste->setNomPersonne('Test des setter');
    $test_scenariste->setPrenomPersonne('Test des setter');
    $test_scenariste->setDateNaissancePersonne('2026-12-17');
    $test_scenariste->setPaysNaissancePersonne('Test des setter');
    $test_scenariste->setNombreContenuScenariste(8);

    echo $test_scenariste->toString();
    ?>