<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Ajouter Sortie</title>
</head>
<body>
    <?php require_once("navbar.php"); require_once("CRUD/conexion.php"); $a=0; 
    require_once("session.php");
    ?>
    <h2>Ajouter Sortie de Stock</h2>
    <form action="" method="POST">
        <label for="date_sortie">Date Sortie</label><br>
        <input type="date" name="date_sortie" value="<?= isset($_POST['date_sortie']) ? $_POST['date_sortie'] : date('Y-m-d') ?>"><br><br>
        <?php
            if (isset($_POST["envoyer"])) {
                if (empty($_POST["date_sortie"])) {
                    echo "Erreur: La date de sortie ne peut pas être vide.";
                    $a = 1;
                } elseif (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $_POST['date_sortie'])) {
                    echo "Erreur: La date de sortie doit être au format AAAA-MM-JJ.";
                    $a = 1;
                }
            }
        ?>

        <label for="id_client">Client</label><br>
        <select name="id_client">
            <?php
                $selected_id = isset($_GET["id_client"]) ? $_GET["id_client"] : "";
                $stm_c = $db->prepare("SELECT * FROM client");
                $stm_c->execute();
                $clients = $stm_c->fetchAll(PDO::FETCH_ASSOC);
                foreach ($clients as $c) {
                    $selected = ($c["id_client"] == $selected_id) ? "selected" : "";
                    echo "<option value='" . $c['id_client'] . "' $selected>" . $c['nom_client'] . "</option>";
                }
            ?>
        </select><br><br>
        <?php
            if (isset($_POST["envoyer"])) {
                if (empty($_POST["id_client"])) {
                    echo "Erreur: Le client ne peut pas être vide.";
                    $a = 1;
                }
            }
        ?>
        <br>
        <input type="submit" name="envoyer" value="Ajouter">
        <input type="submit" name="retour" value="Retour">
    </form>

    <?php
        if (isset($_POST["retour"])) {
            header("Location: liste_sorties.php");
            exit();
        }

        if ($a === 1) {
            die();
        }

        if (isset($_POST["envoyer"])) {

            $date_sortie = trim($_POST["date_sortie"]);
            $id_client = trim($_POST["id_client"]);

            $stm = $db->prepare("SELECT MAX(id_sortie) AS id_sortie FROM sortie_stock");
            $stm->execute();

            $row = $stm->fetch(PDO::FETCH_ASSOC);
            $id_sortie = $row["id_sortie"];

            $stm = $db->prepare("INSERT INTO sortie_stock (date_sortie,id_client) 
                                 VALUES(:date_sortie,:id_client)");

            $stm->execute([
                ":date_sortie" => $date_sortie,
                ":id_client" => $id_client
            ]);

            header("Location: ajouter_detail_sortie.php?id_sortie=$id_sortie");
            exit();
        }
    ?>
</body>
</html>
