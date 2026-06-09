<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio</title>
    <link rel="stylesheet" href="src/style/style.css">
</head>
<body>
    <?php include "src/subpages/nav_bar.php"?>

    <div id="title" style="position: relative; top: 20vh;">
        <div style="display: flex; flex-direction: column;">
            <h3>DÉVELOPPEUR</h3>
            <h1>EVAN DEZELUS</h1>
        </div>

        <img src="src/images/me.jpg" class="profile-picture, img" width="200">
    </div>

    
    <section class="about-me" style="text-align: center;">
        <p class="article">
            Je suis Evan Dezelus, étudiant en première année de BUT Informatique.
            Passionné par le développement logiciel et les nouvelles technologies,
            j'apprécie particulièrement la conception d'applications et la résolution
            de problèmes informatiques.
        </p>

        <p class="article">
            Au cours de ma formation, j'ai réalisé plusieurs <a href="projets.php" class="link">projets</a> me permettant
            de développer mes compétences techniques ainsi que ma capacité à travailler
            en équipe.
        </p>

        <p class="article">
            En dehors de l'informatique, je m'intéresse aux sport (escalade, badminton) que je pratique régulièrement.
        </p>

        <p class="article">
            Je suis également intéressé par les opportunités de stage et d'alternance
            dans le domaine du développement informatique.
        </p>

        <a href="src/cv.pdf"><Button><u>Télécharger Mon CV</u></Button></a>
    </section>
</body>
</html>