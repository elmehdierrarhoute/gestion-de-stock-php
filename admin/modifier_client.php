<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Modifier Client</title>
</head>
<body>
    <?php require_once("navbar.php"); 
    require_once("session.php");
    ?>
    <h2>Modifier Client</h2>
    <?php
        require("CRUD/conexion.php");

        if (isset($_GET["id_client"])) {
            $id_client = $_GET["id_client"];
            $stm = $db->prepare("SELECT * FROM client WHERE id_client = :id_client");
            $stm->execute(["id_client" => $id_client]);
            $data = $stm->fetch();
        }

        if (isset($_POST["modifier"])) {
            $id_client = $_GET["id_client"];
            $nom_client = $_POST["nom_client"];
            $telephone = $_POST["telephone"];
            $adresse = $_POST["adresse"];
            $email = $_POST["email"];

            $stm = $db->prepare("UPDATE client 
                SET nom_client = :nom_client, 
                    telephone = :telephone, 
                    adresse = :adresse
                    email = :email
                WHERE id_client = :id_client");

            $stm->execute([":nom_client" => $nom_client, ":telephone" => $telephone, ":adresse" => $adresse, "id_client" => $id_client, ":email" => $email]);
            header("Location: liste_client.php?modified");
            exit();
        }
    ?>
    <form action="" method="POST">
        <label>Nom Client</label><br>
        <input type="text" name="nom_client" placeholder="Nom du client" value="<?= $data['nom_client'] ?>"><br><br>

        <label>Telephone</label><br>
        <input type="text" name="telephone" placeholder="Telephone du client" value="<?= $data['telephone'] ?>"><br><br>

        <label>Adresse</label><br>
        <input type="text" name="adresse" placeholder="Adresse du client" value="<?= $data['adresse'] ?>"><br><br>

        <label>Email</label><br>
        <input type="text" name="email" placeholder="Email du client" value="<?= $data['email'] ?>"><br><br>

        <input type="submit" name="modifier" value="Modifier">
    </form>

    
</body>
</html>
