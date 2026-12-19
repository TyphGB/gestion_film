<?php
// Projet gestion film
// fichier : modele/Episode.test.php
// Rôle : test de la classe Episode.class.php
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Test de la classe Episode</title>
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
    //Import de la classe Episode
    include_once('../class/Episode.classe.php');

    $test_episode = new Episode(1, "Titre de l'episode", '1h', '1908', '3 millions euros', "titre de l'episode d'avant", 'James Cameron', 'James Cameron', 'Anglais-Français', 5, 'Le film etait plutot pas mal');

    echo $test_episode->toString();


    ?>

    <br>
    <h1>Test des setters et getters</h1>
    <?php
    $test_episode->setIdContenu(1);
    $test_episode->setTitreContenu('Test des setter');
    $test_episode->setDureeContenu('3h');
    $test_episode->setAnneeSortieContenu('1726');
    $test_episode->setBudgetContenu('836 millions');
    $test_episode->setContenuAvantContenu('Test des setter');
    $test_episode->setScenaristeContenu('plus james cameron');
    $test_episode->setRealisateurContenu('Plus james cameron');
    $test_episode->setLangueContenu('Changement de langue');
    $test_episode->setTypeContenuContenu("Changement du type");
    $test_episode->setSaisonEpisode('Changement de la saison');
    $test_episode->setNumeroEpisode(3);

    echo $test_episode->toString();
    ?>