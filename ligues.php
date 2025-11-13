<?php
include "function/db_function.php";
session_start();

if ($_SESSION["id_ligue"] == 2) {
    ?><!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Football</title>
    </head>
    <body>
        
    </body>
    </html>
    
    <?php
} elseif ($_SESSION["id_ligue"] == 3){
    ?><!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Basketball</title>
    </head>
    <body>
        
    </body>
    </html>
    
    <?php
} elseif ($_SESSION["id_ligue"] == 4){
    ?><!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Volley</title>
    </head>
    <body>
        
    </body>
    </html>
    
    <?php
} elseif ($_SESSION["id_ligue"] == 4){
    ?><!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Handball</title>
    </head>
    <body>
        
    </body>
    </html>
    
    <?php
} else {
    ?><!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Page d'admnistration des ligues</title>
    </head>
    <body>
        
    </body>
    </html>
    
    <?php
}
?>