<?php
include "function/db_function.php";
session_start();

$dbh = db_connect();

$pseudo = isset($_POST['pseudo']) ? $_POST['pseudo'] : '';
$mdp = isset($_POST['mdp']) ? $_POST['mdp'] : '';
$submit = isset($_POST['submit']);

if ($submit) {
    $sql = 'SELECT * FROM user WHERE pseudo = :pseudo';

    $params = array(
        ':pseudo' => $pseudo,
    );

    try {
        $sth = $dbh->prepare($sql);
        $sth->execute($params);
        $row = $sth->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $ex) {
        die("Erreur lors de la récupération des données de l'utilisateur" . $ex->getMessage());
    }

    if ($row && password_verify($mdp, $row['mdp'])) {
        $_SESSION['user'] = $row['id_user'];
        $_SESSION['pseudo'] = $row['pseudo'];
        $_SESSION['mdp'] = $row['mdp'];
        $_SESSION['mail'] = $row['mail'];
        $_SESSION['id_usertype'] = $row['id_usertype'];
        $_SESSION['id_ligue'] = $row['id_ligue'];
        header("Location: header.php");
        exit();
    } else {
        echo '<p>Identifiant / Mots de passe incorrect </p>';
        echo "Mdp: " . $mdp;
        print_r($row);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de connexion</title>
</head>

<body>
    <h1>Connexion :</h1>
    <form action="" method="post">
        <p>Identifiant :<br><input type="text" name="pseudo"></p>
        <p>Mot de passe :<br><input type="password" name="mdp"></p>
        <input type="submit" name="submit" value="Se connecter">
    </form>
</body>

</html>