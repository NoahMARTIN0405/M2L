<?php
include "function/db_function.php";
session_start();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
</head>

<body>
    <?php
    if ($_SESSION['user']) {
        echo "<a href='logout.php'>ALLER VOUS FAIRE ENCULER LES ARBITRES</a>";
    } else {
    ?>
        <a href="login.php">Se connecter</a>
        <a href="register.php">S'inscrire</a>
    <?php }
    ?>
</body>

</html>