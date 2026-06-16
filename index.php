<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = htmlspecialchars(trim($_POST['nom'] ?? ''));
    $motDePasse = trim($_POST['motDePasse'] ?? '');
    if (!empty($nom)) {
        $_SESSION['nom'] = $nom;
        header('Location: bienvenue.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="POST">
        <label>Nom d'utilisateur :</label>
        <input type="text" name="nom">
        <label>Mot de passe :</label>
        <input type="password" name="motDePasse">
        <button type="submit">Se connecter</button>
    </form>

</body>
</html>