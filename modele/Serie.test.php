<?php
// Projet gestion film
// fichier : modele/Serie.test.php
// Rôle : test de la classe Serie.class.php
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Test de la classe Série</title>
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
    //connexion du serveur web à la base MySQL
    include_once('Serie.classe.php');

    $test_serie = new Serie(1, 'Titre du serie', '1h', '4 episodes', '3 millions euros', 'James Cameron', 'James Cameron', 'test genre', 'Anglais-Français', 'test du synopsis', 'affiche/Serie/test', 'Le serie etait plutot pas mal');

    echo $test_serie->toString();


    ?>

    <br>
    <h1>Test des setters et getters</h1>
    <?php
    $test_serie->setIdSerie(2);
    $test_serie->setNomSerie('Test des setter');
    $test_serie->setDureeTotalSerie('3h');
    $test_serie->setNbepisodeSerie('6 episodes');
    $test_serie->setBudgetTotalSerie('836 millions');
    $test_serie->setScenaristeSerie('plus james cameron');
    $test_serie->setRealisateurSerie('Plus james cameron');
    $test_serie->setGenreSerie('Genre different');
    $test_serie->setLangueSerie('Changement de langue');
    $test_serie->setTypeContenuSerie("Changement");
    $test_serie->setSynospisSerie('Changement du synospis');
    $test_serie->setAfficheSerie("Changement de l'url");
    $test_serie->setAvisSerie("Changement de l'avis");

    echo $test_serie->toString();
    ?>