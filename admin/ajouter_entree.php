<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Ajouter Entree</title>
</head>
<body>

    <?php require_once("navbar.php"); require_once("CRUD/conexion.php"); $a=0; require_once("session.php");?>
    <h2>Ajouter Entree de Stock</h2>
    <form action="" method="POST">
        <label for="date_entree">Date Entrée</label><br>
        <input type="date" name="date_entree" value="<?= isset($_POST['date_entree']) ? $_POST['date_entree'] : date('Y-m-d') ?>"><br><br>
        <?php
            if (isset($_POST["envoyer"])) {
                if (empty($_POST["date_entree"])) {
                    echo "Erreur: La date d'entrée ne peut pas être vide.";
                    $a = 1;
                } elseif (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $_POST['date_entree'])) {
                    echo "Erreur: La date d'entrée doit être au format AAAA-MM-JJ.";
                    $a = 1;
                }
            }
        ?>

        <label for="id_fournisseur">Fournisseur</label><br>
        <select name="id_fournisseur">
            <?php
                $selected_id = isset($_GET["id_fournisseur"]) ? $_GET["id_fournisseur"] : "";
                $stm_f = $db->prepare("SELECT * FROM fournisseur");
                $stm_f->execute();
                $fournisseurs = $stm_f->fetchAll(PDO::FETCH_ASSOC);
                foreach ($fournisseurs as $f) {
                    $selected = ($f["id_fournisseur"] == $selected_id) ? "selected" : "";
                    echo "<option value='$f[id_fournisseur]' $selected>$f[nom_fournisseur]</option>";
                }
            ?>
        </select><br><br>

        <input type="submit" name="envoyer" value="Ajouter">
        <!-- <input type="submit" name="retour" value="Retour"> -->
    </form>

    <?php
        // if (isset($_POST["retour"])) {
        //     header("Location: liste_entrees.php");
        //     exit();
        // }

        if ($a===1) {
            die();
        }

        if (isset($_POST["envoyer"])) {

            $date_entree = trim($_POST["date_entree"]);
            $id_fournisseur = trim($_POST["id_fournisseur"]);

            $stm = $db->prepare("SELECT MAX(id_entree) AS id_entree FROM entree_stock");
            $stm->execute();

            $row = $stm->fetch(PDO::FETCH_ASSOC);
            $id_entree = $row["id_entree"]+1;

            $stm = $db->prepare("INSERT INTO entree_stock (date_entree,id_fournisseur) 
                                 VALUES(:date_entree,:id_fournisseur)");

            $stm->execute([
                ":date_entree" => $date_entree,
                ":id_fournisseur" => $id_fournisseur
            ]);

            header("Location: ajouter_detail_entree.php?id_entree=$id_entree");
            exit();
        }
    ?>
</body>
</html>