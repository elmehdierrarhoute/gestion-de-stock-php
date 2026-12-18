<?php
require_once("CRUD/conexion.php");
require_once("session.php");

$id_entree = isset($_GET["id_entree"]) ? $_GET["id_entree"] : (isset($_POST["id_entree"]) ? $_POST["id_entree"] : null);

if (isset($_GET["id_detail"]) && isset($_GET["id_entree"])) {
    $id_detail = $_GET["id_detail"];
    $stm = $db->prepare("DELETE FROM detail_entree_stock WHERE id_detail = :x");
    $stm->execute([":x" => $id_detail]);
    header("Location: ajouter_detail_entree.php?deleted&id_entree=" . $_GET["id_entree"]);
    exit();
}

if (isset($_POST["retour"])) {
    header("Location: liste_entrees.php");
    exit();
}

if (isset($_POST["envoyer"])) {
    $a = 0;
    if (empty($_POST["quantite"])) {
        $error = "Erreur: La quantité ne peut pas être vide.";
        $a = 1;
    } elseif (!preg_match("/^\d+$/", $_POST['quantite'])) {
        $error = "Erreur: La quantité doit être un nombre entier positif.";
        $a = 1;
    }

    if ($a === 0) {
        $id_produit = trim($_POST["id_produit"]);
        $quantite   = trim($_POST["quantite"]);
        $stm = $db->prepare("INSERT INTO detail_entree_stock (id_entree, id_produit, quantite) VALUES(:id_entree, :id_produit, :quantite)");
        $stm->execute([":id_entree" => $id_entree, ":id_produit" => $id_produit, ":quantite" => $quantite]);
        header("Location: ajouter_detail_entree.php?added&id_entree=" . $id_entree);
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Ajouter Detail Entree</title>
</head>
<body>
    <?php require_once("navbar.php"); ?>
    <h2>Ajouter Detail Entrée de Stock</h2>
    <?= (isset($_GET["modified"])) ? "<p class='alert'> Modifié avec succès !! </p>"  : "" ?>
    <?= (isset($_GET["deleted"]))  ? "<p class='alert'> Supprimé avec succès !! </p>" : "" ?>
    <?= (isset($_GET["added"]))    ? "<p class='alert'> Ajouté avec succès !! </p>"   : "" ?>
    <?= (isset($error))            ? "<p class='red'>$error</p>"                       : "" ?>

    <form action="?id_entree=<?= htmlspecialchars($id_entree) ?>" method="POST">

        <label for="id_produit">Produit</label><br>
        <select name="id_produit">
            <?php
                $stm = $db->prepare("SELECT * FROM produit");
                $stm->execute();
                $stm->setFetchMode(PDO::FETCH_ASSOC);
                $produits = $stm->fetchAll();
                foreach ($produits as $p) {
                    echo "<option value='" . $p['id_produit'] . "'>" . $p['nom_produit'] . "</option>";
                }
            ?>
        </select><br><br>

        <label for="quantite">Quantité</label><br>
        <input type="number" name="quantite" min="1" value="<?= isset($_POST['quantite']) ? $_POST['quantite'] : ''; ?>"><br><br>

        <input type="submit" name="envoyer" value="Ajouter">
        <input type="submit" name="retour" value="Retour">
    </form>

    <h3>Détails de cette entrée</h3>
    <?php
        $stm = $db->prepare("
            SELECT ds.id_detail, ds.id_entree, ds.quantite, p.nom_produit
            FROM detail_entree_stock ds
            JOIN produit p ON ds.id_produit = p.id_produit
            WHERE ds.id_entree = :x
        ");
        $stm->execute([":x" => $id_entree]);
        $stm->setFetchMode(PDO::FETCH_ASSOC);
        $data = $stm->fetchAll();

        if (empty($data)) {
            echo "<p>Aucun détail ajouté pour cette entrée.</p>";
        } else {
            $table = "<table border='1'>";
            $table .= "<tr>
                    <td>Produit</td>
                    <td>Quantité</td>
                    <td>Action</td>
                    </tr>";
            foreach ($data as $L) {
                $table .= "<tr>
                    <td>" . $L['nom_produit'] . "</td>
                    <td>" . $L['quantite'] . "</td>
                    <td>
                        <a class='btn btn-delete' href='ajouter_detail_entree.php?id_detail=" . $L['id_detail'] . "&id_entree=" . $L['id_entree'] . "'>Supprimer</a>
                    </td>
                    </tr>";
            }
            $table .= "</table>";
            echo $table;
        }
    ?>
</body>
</html>