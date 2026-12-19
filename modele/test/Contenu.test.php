<?php
// Projet gestion film
// fichier : modele/Contenu.test.php
// Rôle : test de la classe Contenu.class.php
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Test de la classe Contenu</title>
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
    //Import de la classe Contenu
    include_once('../class/Contenu.classe.php');

    $test_contenu = new Contenu(1, 'Titre du Contenu', '1h', '1908', '3 millions euros', "titre du contenu d'avant", 'James Cameron', 'James Cameron', 'Anglais-Français');

    echo $test_contenu->toString();


    ?>

    <br>
    <h1>Test des setters et getters</h1>
    <?php
    $test_contenu->setIdContenu(1);
    $test_contenu->setTitreContenu('Test des setter');
    $test_contenu->setDureeContenu('3h');
    $test_contenu->setAnneeSortieContenu('1726');
    $test_contenu->setBudgetContenu('836 millions');
    $test_contenu->setContenuAvantContenu('Test des setter');
    $test_contenu->setScenaristeContenu('plus james cameron');
    $test_contenu->setRealisateurContenu('Plus james cameron');
    $test_contenu->setLangueContenu('Changement de langue');
    $test_contenu->setTypeContenuContenu("Changement");

    echo $test_contenu->toString();
    ?>