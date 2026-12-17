<?php
// Projet gestion film
// fichier : modele/Realisateur.test.php
// Rôle : test de la classe Realisateur.class.php
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Test de la classe Realisateur</title>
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
    //Import de la classe Realisateur
    include_once('Realisateur.classe.php');

    $test_realisateur = new Realisateur(1, "Prenom du realisateur", "Prenom du realisateur", '2001-12-12', 'test du pays', 5);
    echo $test_realisateur->toString();


    ?>

    <br>
    <h1>Test des setters et getters</h1>
    <?php
    $test_realisateur->setIdRealisateur(1);
    $test_realisateur->setNomRealisateur('Test des setter');
    $test_realisateur->setPrenomRealisateur('Test des setter');
    $test_realisateur->setDateNaissanceRealisateur('2026-12-17');
    $test_realisateur->setPaysNaissanceRealisateur('Test des setter');
    $test_realisateur->setNombreContenuRealisateur(8);

    echo $test_realisateur->toString();
    ?>