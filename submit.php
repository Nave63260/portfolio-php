<?php

function clean($s) {
    $s = trim($s);
    $s = str_replace(["\r", "\n"], [' ', ' '], $s);
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Method not allowed";
    exit;
}

$first_name = isset($_POST['first_name']) ? clean($_POST['first_name']) : '';
$last_name  = isset($_POST['last_name'])  ? clean($_POST['last_name'])  : '';
$email      = isset($_POST['email'])      ? filter_var($_POST['email'], FILTER_SANITIZE_EMAIL) : '';
$tel        = isset($_POST['tel'])        ? clean($_POST['tel']) : '';
$reason     = isset($_POST['reason'])     ? clean($_POST['reason']) : '';
$date       = isset($_POST['date'])       ? clean($_POST['date']) : '';
$more       = isset($_POST['more'])       ? clean($_POST['more']) : '';

$errors = [];
if ($first_name === '') $errors[] = 'Le prénom est requis.';
if ($last_name === '')  $errors[] = 'Le nom est requis.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
if ($more === '') $errors[] = 'Le message est requis.';

if (!empty($errors)) {
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="utf-8">
        <title>Erreur - Contact</title>
        <link rel="stylesheet" href="src/style/style.css">
    </head>
    <body class="center-page">
        <?php include "src/subpages/nav_bar.php"; ?>
        <div class="centered-container">
            <h1>Erreur</h1>
            <ul>
                <?php foreach ($errors as $e) { echo '<li>'.htmlspecialchars($e).'</li>'; } ?>
            </ul>
            <p><a href="contact.php">Retour au formulaire</a></p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

$subject = 'Nouveau message depuis le formulaire de contact';
$body = "Nom: $last_name\nPrénom: $first_name\nEmail: $email\nTél: $tel\nRaison: $reason\nDate: $date\n\nMessage:\n$more\n";

$logdir = __DIR__ . '/src';
$logfile = $logdir . '/messages.log';
$logentry = "---\n" . date('c') . "\n" . $body . "\n";
@file_put_contents($logfile, $logentry, FILE_APPEND | LOCK_EX);

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Merci</title>
    <link rel="stylesheet" href="src/style/style.css">
</head>
<body class="center-page">
    <?php include "src/subpages/nav_bar.php"; ?>
    <div class="centered-container">
        <h1>Merci</h1>
        <p>Votre message a été enregistré.</p>
        <p><a href="contact.php">Retour</a></p>
    </div>
</body>
</html>
