<?php
// Projet gestion film
// fichier : modele/Film.test.php
// Rôle : test de la classe Film.class.php
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Test de la classe Film</title>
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
    //Import de la classe Film
    include_once('../class/Film.classe.php');

    $test_film = new Film(1, 'Titre du film', '1h', '1908', '3 millions euros', "titre du film d'avant", 'James Cameron', 'James Cameron', 'test genre', 'Anglais-Français', 'test du synopsis', 'affiche/film/test', 'Le film etait plutot pas mal');

    echo $test_film->toString();


    ?>

    <br>
    <h1>Test des setters et getters</h1>
    <?php
    $test_film->setIdContenu(1);
    $test_film->setTitreContenu('Test des setter');
    $test_film->setDureeContenu('3h');
    $test_film->setAnneeSortieContenu('1726');
    $test_film->setBudgetContenu('836 millions');
    $test_film->setContenuAvantContenu('Test des setter');
    $test_film->setScenaristeContenu('plus james cameron');
    $test_film->setRealisateurContenu('Plus james cameron');
    $test_film->setGenreFilm('Genre different');
    $test_film->setLangueContenu('Changement de langue');
    $test_film->setTypeContenuContenu("Changement");
    $test_film->setSynospisFilm('Changement du synospis');
    $test_film->setAfficheFilm("Changement de l'url");
    $test_film->setAvisFilm("Changement de l'avis");

    echo $test_film->toString();
    ?>