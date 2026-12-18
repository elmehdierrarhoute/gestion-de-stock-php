<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Modifier Entree</title>
</head>
<body>
    <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <?php require_once("navbar.php"); 
    require_once("session.php");
    ?>
    <h2>Modifier Entrée de Stock</h2>

    <?php
        require_once("CRUD/conexion.php");

        if (isset($_GET["id_entree"])) {
            $id_entree = $_GET["id_entree"];
            $stm = $db->prepare("SELECT e.*, f.nom_fournisseur 
                                  FROM entree_stock e 
                                  JOIN fournisseur f ON e.id_fournisseur = f.id_fournisseur
                                  WHERE e.id_entree = :id_entree");
            $stm->execute([":id_entree" => $id_entree]);
            $data = $stm->fetch(PDO::FETCH_ASSOC);
        }

        if (isset($_POST["modifier"])) {
            $id_entree = $_GET["id_entree"];
            $date_entree = $_POST["date_entree"];
            $id_fournisseur = $_POST["id_fournisseur"];

            $stm = $db->prepare("UPDATE entree_stock 
                SET date_entree = :date_entree, 
                    id_fournisseur = :id_fournisseur
                WHERE id_entree = :id_entree");

            $stm->execute([
                ":date_entree"     => $date_entree,
                ":id_fournisseur"  => $id_fournisseur,
                ":id_entree"       => $id_entree
            ]);

            header("Location: liste_entrees.php?modified");
            exit();
        }

        // Fetch all fournisseurs for the dropdown
        $stm_f = $db->prepare("SELECT * FROM fournisseur");
        $stm_f->execute();
        $fournisseurs = $stm_f->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <form action="" method="POST">
        <label>Date Entrée</label><br>
        <input type="date" name="date_entree" value="<?= $data['date_entree'] ?>"><br><br>

        <label>Fournisseur</label><br>
        <select name="id_fournisseur">
            <?php foreach ($fournisseurs as $f): ?>
                <option value="<?= $f['nom_fournisseur'] ?>" 
                    <?= $f['id_fournisseur'] == $data['id_fournisseur'] ? 'selected' : '' ?>>
                    <?= $f['nom_fournisseur'] ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <input type="submit" name="modifier" value="Modifier">
    </form>

</body>
</html>