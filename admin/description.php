<?php
require_once("CRUD/conexion.php");
require_once("session.php");

if (!isset($_GET["id_produit"])) {
    header("Location: liste_produit.php");
    exit();
}

$stm = $db->prepare("SELECT * FROM produit WHERE id_produit = :x");
$stm->execute([":x" => $_GET["id_produit"]]);
$stm->setFetchMode(PDO::FETCH_ASSOC);
$produit = $stm->fetch();

if (!$produit) {
    header("Location: liste_produit.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Description Produit</title>
</head>
<body>
    <?php 
        require_once("navbar.php"); 
        if (isset($_POST["retour"])) {
            header("Location: liste_produit.php");
            exit();
        } 
    ?>
    <h2><?= $produit["nom_produit"] ?></h2>
    <p><?= $produit["description"] ?></p>
    <form action="" method="POST">
        <input type="submit" name="retour" value="Retour">
    </form>
</body>
</html>