<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" href="src/style/style.css">
</head>
<body style="display: flex; justify-content: center; align-items: center;">
    <?php include "src/subpages/nav_bar.php"?>
    
    <form action="submit.php" id="contact" method="POST">

        <h1>Me Contacter</h1>

        <div class="horizontal_form_element">
            <div class="demi_vertical_form_element" style="margin-right: 10px;">
                <label for="last_name">Nom</label>
                <input type="text" id="last_name" class="input_nom" name="last_name" required>
            </div>
            <div class="demi_vertical_form_element" style="margin-left: 10px;">
                <label for="first_name">Prenom</label>
                <input type="text" id="first_name" class="input_prenom" name="first_name" required>
            </div>
        </div>

        <div class="vertical_form_element">
            <label for="email">Email</label>
            <input type="email" id="email" class="input" name="email" required>
        </div>

        <div class="vertical_form_element">
            <label for="tel">Tel</label>
            <input type="text" id="tel" class="input" name="tel">
        </div>

        <div class="vertical_form_element">
            <label for="reason">Raison</label>
            <select name="reason" id="reason">
                <option hidden="" selected=""></option>
                <option value="1">Une question ?</option>
                <option value="2">Un Rendez-vous</option>
                <option value="3">Autre</option>
            </select>
        </div>

        <div class="vertical_form_element">
            <label for="date">Date</label>
            <input type="date" name="date" onfocus="this.showPicker()">
        </div>

        <div class="vertical_form_element">
            <label for="more">Plus de details ?</label>
            <textarea name="more" id="more" required=""></textarea>
        </div>

        <div class="horizontal_form_element">
            <input type="submit">
            <input type="reset">
        </div>
    </form>
</body>
</html>