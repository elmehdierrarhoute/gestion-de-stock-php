<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Modifier Fournisseur</title>
</head>
<body>
    <?php require_once("navbar.php"); 
    require_once("session.php");
    ?>
    <h2>Modifier Fournisseur</h2>
    <?php
        require("CRUD/conexion.php");

        if (isset($_GET["id_fournisseur"])) {
            $id_fournisseur = $_GET["id_fournisseur"];
            $stm = $db->prepare("SELECT * FROM fournisseur WHERE id_fournisseur = :id_fournisseur");
            $stm->execute(["id_fournisseur" => $id_fournisseur]);
            $data = $stm->fetch();
        }

        if (isset($_POST["modifier"])) {
            $id_fournisseur = $_GET["id_fournisseur"];
            $nom_fournisseur = $_POST["nom_fournisseur"];
            $telephone = $_POST["telephone"];
            $adresse = $_POST["adresse"];

            $stm = $db->prepare("UPDATE fournisseur 
                SET nom_fournisseur = :nom_fournisseur, 
                    telephone = :telephone, 
                    adresse = :adresse
                WHERE id_fournisseur = :id_fournisseur");

            $stm->execute([":nom_fournisseur" => $nom_fournisseur, ":telephone" => $telephone, ":adresse" => $adresse, "id_fournisseur" => $id_fournisseur]);
            header("Location: liste_fournisseur.php?modified");
            exit();
        }
    ?>
    <form action="" method="POST">
        <label>Nom Fournisseur</label><br>
        <input type="text" name="nom_fournisseur" placeholder="Nom du fournisseur" value="<?= $data['nom_fournisseur'] ?>"><br><br>

        <label>Telephone</label><br>
        <input type="text" name="telephone" placeholder="Telephone du fournisseur" value="<?= $data['telephone'] ?>"><br><br>

        <label>Adresse</label><br>
        <input type="text" name="adresse" placeholder="Adresse du fournisseur" value="<?= $data['adresse'] ?>"><br><br>

        <input type="submit" name="modifier" value="Modifier">
    </form>
</body>
</html>
