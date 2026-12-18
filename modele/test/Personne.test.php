<?php
// Projet gestion film
// fichier : modele/Personne.test.php
// Rôle : test de la classe Personne.class.php
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Test de la classe Personne</title>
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
    //Import de la classe Personne
    include_once('../class/Personne.classe.php');

    $test_personne = new Personne(1, "Prenom de la personne", "Prenom de la personne", '2001-12-12', 'test du pays');
    echo $test_personne->toString();


    ?>

    <br>
    <h1>Test des setters et getters</h1>
    <?php
    $test_personne->setIdPersonne(1);
    $test_personne->setNomPersonne('Test des setter');
    $test_personne->setPrenomPersonne('Test des setter');
    $test_personne->setDateNaissancePersonne('2026-12-17');
    $test_personne->setPaysNaissancePersonne('Test des setter');

    echo $test_personne->toString();
    ?>