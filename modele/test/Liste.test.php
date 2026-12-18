<?php
// Projet gestion film
// fichier : modele/Liste.test.php
// Rôle : test de la classe Liste.class.php
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Test de la classe Liste</title>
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
    //Import de la classe Liste
    include_once('../class/Liste.classe.php');

    $test_liste = new Liste(1, 'Titre de la liste', 'Description de la liste');

    echo $test_liste->toString();


    ?>

    <br>
    <h1>Test des setters et getters</h1>
    <?php
    $test_liste->setIdListe(2);
    $test_liste->setNomListe('Test des setter');
    $test_liste->setDescriptionListe('changement de la description de la liste');

    echo $test_liste->toString();
    ?>