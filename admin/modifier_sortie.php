<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Modifier Sortie</title>
</head>
<body>
    <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <?php require_once("navbar.php"); 
    require_once("session.php");
    ?>
    <h2>Modifier Sortie de Stock</h2>

    <?php
        require_once("CRUD/conexion.php");

        if (isset($_GET["id_sortie"])) {
            $id_sortie = $_GET["id_sortie"];
            $stm = $db->prepare("SELECT s.*, c.nom_client 
                                  FROM sortie_stock s 
                                  JOIN client c ON s.id_client = c.id_client
                                  WHERE s.id_sortie = :id_sortie");
            $stm->execute([":id_sortie" => $id_sortie]);
            $data = $stm->fetch(PDO::FETCH_ASSOC);
        }

        if (isset($_POST["modifier"])) {
            $id_sortie = $_GET["id_sortie"];
            $date_sortie = $_POST["date_sortie"];
            $id_client = $_POST["id_client"];

            $stm = $db->prepare("UPDATE sortie_stock 
                SET date_sortie = :date_sortie, 
                    id_client = :id_client
                WHERE id_sortie = :id_sortie");

            $stm->execute([
                ":date_sortie" => $date_sortie,
                ":id_client"   => $id_client,
                ":id_sortie"   => $id_sortie
            ]);

            header("Location: liste_sorties.php?modified");
            exit();
        }

        // Fetch all clients for the dropdown
        $stm_c = $db->prepare("SELECT * FROM client");
        $stm_c->execute();
        $clients = $stm_c->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <form action="" method="POST">
        <label>Date Sortie</label><br>
        <input type="date" name="date_sortie" value="<?= $data['date_sortie'] ?>"><br><br>

        <label>Client</label><br>
        <select name="id_client">
            <?php foreach ($clients as $c): ?>
                <option value="<?= $c['id_client'] ?>" 
                    <?= $c['id_client'] == $data['id_client'] ? 'selected' : '' ?>>
                    <?= $c['nom_client'] ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <input type="submit" name="modifier" value="Modifier">
    </form>

</body>
</html>
