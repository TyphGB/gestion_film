<?php
// Projet gestion film
// fichier : modele/Avis.test.php
// Rôle : test de la classe Avis.class.php
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Test de la classe Avis</title>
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
    //Import de la classe Avis
    include_once('../class/Avis.classe.php');

    $test_avis = new Avis(1, 10, "Test du commentaire");
    echo $test_avis->toString();


    ?>

    <br>
    <h1>Test des setters et getters</h1>
    <?php
    $test_avis->setIdAvis(1);
    $test_avis->setNoteAvis(5);
    $test_avis->setCommentaireAvis('Test des setter');

    echo $test_avis->toString();
    ?>