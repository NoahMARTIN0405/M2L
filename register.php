<?php
include 'function/db_function.php';
session_start();

$dbh = db_connect();

$pseudo = isset($_POST['pseudo']) ? $_POST['pseudo'] : '';
$mdp = isset($_POST['mdp']) ? $_POST['mdp'] : '';
$mdpconfirm = isset($_POST['mdpconfirm']) ? $_POST['mdpconfirm'] : '';
$mail = isset($_POST['mail']) ? $_POST['mail'] : '';
$id_ligue = isset($_POST['id_ligue']) ? $_POST['id_ligue'] : '';
$submit = isset($_POST['submit']);

if ($mdp == $mdpconfirm) {
    $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);
} else {
    header('Location: register.php');
    $_SESSION["mdpDiff"] = '<p>Mot de passes différents du mots de passes précédent </p>';
    exit();
}

if ($submit) {
    $sql = "INSERT INTO `user`(`pseudo`, `mdp`, `mail`, `id_usertype`, `id_ligue`) VALUES (:pseudo,:mdp,:mail,1,:id_ligue)";
    $params = array(
        ":pseudo" => $pseudo,
        ":mdp" => $mdp_hash,
        ":mail" => $mail,
        ":id_ligue" => $id_ligue
    );

    try {
        $sth = $dbh->prepare($sql);
        $sth->execute($params);
    } catch (PDOException $ex) {
        die("Erreur lors de l'inseertion des données de l'utilisateur" . $ex->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'inscription</title>
</head>

<body>
    <h1>Page d'inscription :</h1>
    <form action="" method="post">
        <p>Indentifiant : <br><input type="text" name="pseudo"></p>
        <p>Mail de contact : <br><input type="text" name="mail"></p>
        <p>Ligues : <br><select name="id_ligue" id="">
                <option value="2">Football</option>
                <option value="3">Basketball</option>
                <option value="4">Volley</option>
                <option value="5">Handball</option>
            </select></p>
        <p>Mot de passe : <br><input type="password" name="mdp"></p>
        <?php
        if ($_SESSION["mdpDiff"]) {
            echo $_SESSION['mdpDiff'];
        }
        ?>
        <p>Confirmer le mot de passe : <br><input type="password" name="mdpconfirm"></p>
        <p><input type="submit" name="submit"></p>
    </form>
</body>

</html>