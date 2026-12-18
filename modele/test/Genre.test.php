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
    include_once('../class/Genre.classe.php');

    $test_genre = new Genre(1, 'Libelle du genre');

    echo $test_genre->toString();


    ?>

    <br>
    <h1>Test des setters et getters</h1>
    <?php
    $test_genre->setIdgenre(2);
    $test_genre->setLibelleGenre('Test des setter');

    echo $test_genre->toString();
    ?>