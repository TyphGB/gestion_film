<?php
// Projet gestion film
// fichier : modele/Saison.test.php
// Rôle : test de la classe Saison.class.php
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
    //Import de la classe Saison
    include_once('../class/Saison.classe.php');

    $test_saison = new Saison(1, 'Titre du saison', 3, 'Test de la serie');

    echo $test_saison->toString();


    ?>

    <br>
    <h1>Test des setters et getters</h1>
    <?php
    $test_saison->setIdSaison(2);
    $test_saison->setNomSaison('Test des setter');
    $test_saison->setNumeroSaison(2);
    $test_saison->setSerieSaison('Test des setter');

    echo $test_saison->toString();
    ?>