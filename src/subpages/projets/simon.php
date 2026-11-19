<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jeu Du Simon</title>
    <link rel="stylesheet" href="../../style/style.css">
</head>
<body>
    <?php include "sub_nav_bar.php"?>

    <div class="article_projet">
        <img src="../../images/simon.jpg" width="700" class="projet_illustration_image, img">

        <h1>Jeu du Simon</h1>

        <p>
        Ce projet consiste à recréer le célèbre jeu électronique <strong>Simon</strong> en utilisant le langage de programmation Python.
        Le but du jeu est de mémoriser et reproduire une séquence de couleurs ou de sons qui s’allonge à chaque tour.
        </p>

        <p>
            Le programme génère aléatoirement une séquence de couleurs.
            À chaque tour, une nouvelle couleur est ajoutée à la séquence.
            Le joueur doit reproduire la séquence complète dans le bon ordre.
        </p>

        <div style="display: flex; align-items: center; justify-content: center;">

            <div style="flex-direction: column; font-size: medium;">
                <h2>Technologies utilisées</h2>
                <p>Python (logique du jeu)</p>
                <p>Module <code>random</code> pour la génération des séquences</p>
                <p>Module <code>time</code> pour les pauses entre les affichages</p>
            </div>

            <div style="flex-direction: column; font-size: medium;">
                <h2>Objectifs</h2>
                <p>Comprendre les bases de la programmation en Python</p>
                <p>Gérer les entrées utilisateur</p>
                <p>Utiliser des boucles et des conditions</p>
                <p>Manipuler des listes et des séquences</p>
            </div>

            <h1><a class="pnk" href="https://fr.wikipedia.org/wiki/Simon_(jeu)"><Button style="font-size: large;"><u>En savoir plus...</u></Button></a></h1>

        </div>

    </div>
</body>
</html>