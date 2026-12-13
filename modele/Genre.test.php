<?php
// Projet gestion film
// fichier : modele/genre.test.php
// Rôle : test de la classe Genre.class.php
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Test de la classe Genre</title>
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
    //Import de la classe Genre
    include_once('Genre.classe.php');

    $test_genre = new Genre(1, 'Libelle du genre');

    echo $test_genre->toString();


    ?>

    <br>
    <h1>Test des setters et getters</h1>
    <?php
    $test_film->setIdFilm(1);
    $test_film->setTitreFilm('Test des setter');
    $test_film->setDureeFilm('3h');
    $test_film->setAnneeSortieFilm('1726');
    $test_film->setBudgetFilm('836 millions');
    $test_film->setFilmAvantFilm('Test des setter');
    $test_film->setScenaristeFilm('plus james cameron');
    $test_film->setRealisateurFilm('Plus james cameron');
    $test_film->setGenreFilm('Genre different');
    $test_film->setLangueFilm('Changement de langue');
    $test_film->setTypeContenuFilm("Changement");
    $test_film->setSynospisFilm('Changement du synospis');
    $test_film->setAfficheFilm("Changement de l'url");
    $test_film->setAvisFilm("Changement de l'avis");

    echo $test_film->toString();
    ?>