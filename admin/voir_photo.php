<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Photo Produit</title>
</head>
<body>
    <?php require_once("navbar.php"); require_once("CRUD/conexion.php"); require_once("session.php");?>

    <?php
        if (isset($_GET["id_produit"])) {
            $id_produit = $_GET["id_produit"];
            $stm = $db->prepare("SELECT * FROM produit WHERE id_produit = :id_produit");
            $stm->execute([":id_produit" => $id_produit]);
            $data = $stm->fetch();
        }

        if (isset($_POST["retour"])) {
            header("Location: liste_produit.php");
            exit();
        }
    ?>

    <h2>Photo de : <?= $data['nom_produit'] ?></h2>
    <img src="uploads/<?= $data['image'] ?>" style="max-width:600px; max-height:600px;">
    <br><br>
    <form action="" method="POST">
        <input type="submit" name="retour" value="Retour">
    </form>

    <?php
        if (isset($_POST["retour"])) {
            header("Location: liste_produit.php");
            exit();
        } 
    ?>

</body>
</html>