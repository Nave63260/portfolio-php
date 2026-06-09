<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centres d'intérêts</title>
    <link rel="stylesheet" href="src/style/style.css">
    <style>body {height: fit-content; overflow: scroll; height: calc(inherit + 50px);}</style>
</head>
<body>
    <?php include "src/subpages/nav_bar.php"?>
    
    <div id="title">
        <h1>MES CENTRES D'INTÉRÊTS</h1>
        <br><br><br><br><br><br><br>
        <h1>⮟</h1>
    </div>
    
    <div id="articles">
        <article class="parcours_div">
            <img src="src/images/bupbrezet.jpg" height="300" class="img" title="Salle d'escalade de Clermont">
            <div class="inner_parcours_div">
                <h2>Escalade</h2>
                <p>Je pratique l'escalade régulièrement, notamment au B’up. Cette activité développe ma persévérance, ma concentration et ma gestion du stress face à des voies exigeantes.</p>
                <p>J'apprécie autant les blocs techniques que les grandes voies, et j'aime travailler la gestuelle et la lecture de mouvement.</p>
            </div>
        </article>

        <article class="parcours_div">
            <div class="inner_parcours_div">
                <h2>Puzzles & Cubes</h2>
                <p>Passionné de casse-tête, je résous régulièrement des Rubik's Cubes et d'autres puzzles mécaniques. J'aime le mélange de logique, de mémoire et de technique que ces jeux demandent.</p>
                <p>Je pratique différentes méthodes de résolution et je m'intéresse aussi à la création et à l'optimisation d'algorithmes pour améliorer mes temps.</p>
            </div>
            <img src="src/images/puzzle.jpeg" height="300" class="img" title="Puzzles et logique">
        </article>

        <article class="parcours_div">
            <img src="src/images/cdi_pjb.jpg" height="300" class="img" title="Lecture et bibliothèque">
            <div class="inner_parcours_div">
                <h2>Lecture</h2>
                <p>La lecture est une autre de mes passions : romans, essais et science-fiction. Elle nourrit ma curiosité et m'aide à développer des perspectives différentes, utiles tant personnellement que professionnellement.</p>
                <p>Je lis pour me détendre, pour apprendre et pour découvrir de nouvelles idées et styles narratifs.</p>
            </div>
        </article>

        <article class="parcours_div">
            <div class="inner_parcours_div">
                <h2>Badminton</h2>
                <p>Je pratique le badminton en loisir et en club. Ce sport rapide améliore ma réactivité, mon endurance et mon sens du jeu en équipe.</p>
                <p>Les échanges soutenus et la stratégie de placement sont des aspects du jeu que j'apprécie particulièrement.</p>
            </div>
            <img src="src/images/badminton.webp" height="300" class="img" title="Badminton et sport">
        </article>
    </div>
</body>
</html>