
<?php
session_start();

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

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION["nom"] = htmlspecialchars(trim($_POST["nom"]));
}
if (isset($_SESSION["nom"])) {
   echo "Bonjour, " . $_SESSION["nom"];
} else {
    echo ("Erreur connexion requise");
}
?>

   <a href="logout.php"><button type="submit">Se déconnecter</button></a>

</body>
</html>