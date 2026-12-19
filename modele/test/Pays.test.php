<?php
// Projet gestion film
// fichier : modele/Pays.test.php
// Rôle : test de la classe Pays.class.php
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Test de la classe Pays</title>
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
    //Import de la classe Pays
    include_once('../class/Pays.classe.php');

    $test_pays = new Pays(1, 'Nom du pays', 'Capitale du pays');

    echo $test_pays->toString();


    ?>

    <br>
    <h1>Test des setters et getters</h1>
    <?php
    $test_pays->setIdPays(2);
    $test_pays->setNomPays('Test des setter');
    $test_pays->setCapitalePays('Test des setter');

    echo $test_pays->toString();
    ?>