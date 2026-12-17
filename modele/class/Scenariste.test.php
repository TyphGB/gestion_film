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
    include_once('Scenariste.classe.php');

    $test_scenariste = new Scenariste(1, "Prenom du scenariste", "Prenom du scénariste", '2001-12-12', 'test du pays', 5);
    echo $test_scenariste->toString();


    ?>

    <br>
    <h1>Test des setters et getters</h1>
    <?php
    $test_scenariste->setIdScenariste(1);
    $test_scenariste->setNomScenariste('Test des setter');
    $test_scenariste->setPrenomScenariste('Test des setter');
    $test_scenariste->setDateNaissanceScenariste('2026-12-17');
    $test_scenariste->setPaysNaissanceScenariste('Test des setter');
    $test_scenariste->setNombreContenuScenariste(8);

    echo $test_scenariste->toString();
    ?>