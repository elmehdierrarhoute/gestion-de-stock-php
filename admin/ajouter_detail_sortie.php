<?php
require_once("CRUD/conexion.php");
require_once("session.php");

$id_sortie = isset($_GET["id_sortie"]) ? $_GET["id_sortie"] : (isset($_POST["id_sortie"]) ? $_POST["id_sortie"] : null);

if (isset($_GET["id_detail"]) && isset($_GET["id_sortie"])) {
    $id_detail = $_GET["id_detail"];
    $stm = $db->prepare("DELETE FROM detail_sortie_stock WHERE id_detail = :x");
    $stm->execute([":x" => $id_detail]);
    header("Location: ajouter_detail_sortie.php?deleted&id_sortie=" . $_GET["id_sortie"]);
    exit();
}

if (isset($_POST["retour"])) {
    header("Location: liste_sorties.php");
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

        // Check stock but don't decrement — that only happens on Valider
        $stm = $db->prepare("SELECT nom_produit, quantite_stock FROM produit WHERE id_produit = :id_produit");
        $stm->execute([":id_produit" => $id_produit]);
        $produit = $stm->fetch(PDO::FETCH_ASSOC);

        if ($quantite > $produit['quantite_stock']) {
            $error = "Erreur: Stock insuffisant pour \"" . $produit['nom_produit'] . "\". Stock disponible: " . $produit['quantite_stock'] . ".";
        } else {
            $stm = $db->prepare("INSERT INTO detail_sortie_stock (id_sortie, id_produit, quantite) VALUES(:id_sortie, :id_produit, :quantite)");
            $stm->execute([":id_sortie" => $id_sortie, ":id_produit" => $id_produit, ":quantite" => $quantite]);
            header("Location: ajouter_detail_sortie.php?added&id_sortie=" . $id_sortie);
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Ajouter Detail Sortie</title>
</head>
<body>
    <?php require_once("navbar.php"); ?>
    <h2>Ajouter Detail Sortie de Stock</h2>
    <?= (isset($_GET["modified"])) ? "<p class='alert'> Modifié avec succès !! </p>" : "" ?>
    <?= (isset($_GET["deleted"]))  ? "<p class='alert'> Supprimé avec succès !! </p>" : "" ?>
    <?= (isset($_GET["added"]))    ? "<p class='alert'> Ajouté avec succès !! </p>"   : "" ?>
    <?= (isset($error))            ? "<p class='red'>$error</p>"                       : "" ?>

    <form action="?id_sortie=<?= htmlspecialchars($id_sortie) ?>" method="POST">

        <label>Sortie sélectionnée</label><br>
        <?php
            if ($id_sortie) {
                $stm = $db->prepare("SELECT * FROM sortie_stock WHERE id_sortie = :x");
                $stm->execute([":x" => $id_sortie]);
                $sortie = $stm->fetch(PDO::FETCH_ASSOC);
                if ($sortie) {
                    echo "<strong>" . $sortie['id_sortie'] . " - " . $sortie['date_sortie'] . "</strong>";
                }
            }
        ?>
        <br><br>

        <label for="id_produit">Produit</label><br>
        <select name="id_produit">
            <?php
                $stm = $db->prepare("SELECT id_produit, nom_produit, quantite_stock FROM produit");
                $stm->execute();
                $stm->setFetchMode(PDO::FETCH_ASSOC);
                $produits = $stm->fetchAll();
                foreach ($produits as $p) {
                    echo "<option value='" . $p['id_produit'] . "'>" . $p['nom_produit'] . " (Stock: " . $p['quantite_stock'] . ")</option>";
                }
            ?>
        </select><br><br>

        <label for="quantite">Quantité</label><br>
        <input type="number" name="quantite" min="1" value="<?= isset($_POST['quantite']) ? $_POST['quantite'] : ''; ?>"><br><br>

        <input type="submit" name="envoyer" value="Ajouter">
        <input type="submit" name="retour" value="Retour">
    </form>

    <h3>Détails de cette sortie</h3>
    <?php
        $stm = $db->prepare("
            SELECT ds.id_detail, ds.id_sortie, ds.quantite, p.nom_produit
            FROM detail_sortie_stock ds
            JOIN produit p ON ds.id_produit = p.id_produit
            WHERE ds.id_sortie = :x
        ");
        $stm->execute([":x" => $id_sortie]);
        $stm->setFetchMode(PDO::FETCH_ASSOC);
        $data = $stm->fetchAll();

        if (empty($data)) {
            echo "<p>Aucun détail ajouté pour cette sortie.</p>";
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
                        <a class='btn btn-delete' href='ajouter_detail_sortie.php?id_detail=" . $L['id_detail'] . "&id_sortie=" . $L['id_sortie'] . "'>Supprimer</a>
                    </td>
                    </tr>";
            }
            $table .= "</table>";
            echo $table;
        }
    ?>
</body>
</html>