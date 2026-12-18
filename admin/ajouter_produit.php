<?php 
require_once("navbar.php"); 
require_once("session.php");
require_once("CRUD/conexion.php"); // Load DB connection early

$has_errors = false; // Using a clearer variable name than $a

// 1. PROCESS FORM SUBMISSION ONLY WHEN BUTTON IS CLICKED
if (isset($_POST["envoyer"])) {
    
    // Validate Nom Produit
    if (empty($_POST["nom_produit"])) {
        $nom_error = "Erreur: Le nom du produit ne peut pas être vide.";
        $has_errors = true;
    } 
    // elseif (!preg_match("/^[a-zA-Z\s]+$/", $_POST['nom_produit'])) {
    //     $nom_error = "Erreur: Le nom du produit ne peut contenir que des lettres.";
    //     $has_errors = true;
    // }

    // Validate Description
    if (empty($_POST["description"])) {
        $desc_error = "Erreur: La description du produit ne peut pas être vide.";
        $has_errors = true;
    }

    // Validate Prix
    if (empty($_POST["prix"])) {
        $prix_error = "Erreur: Le prix du produit ne peut pas être vide.";
        $has_errors = true;
    } elseif (!preg_match("/^\d+(\.\d+)?$/", $_POST['prix'])) {
        $prix_error = "Erreur: Le prix du produit ne peut contenir que des nombres.";
        $has_errors = true;
    }

    // Validate Quantite Stock
    if (empty($_POST["quantite_stock"])) {
        $qty_error = "Erreur: La quantite stock du produit ne peut pas être vide.";
        $has_errors = true;
    } elseif (!preg_match("/^\d+$/", $_POST['quantite_stock'])) {
        $qty_error = "Erreur: La quantite stock du produit ne peut contenir que des nombres.";
        $has_errors = true;
    }

    // Validate Seuil
    if (empty($_POST["seuil"])) {
        $seuil_error = "Erreur: Le seuil du produit ne peut pas être vide.";
        $has_errors = true;
    } elseif (!preg_match("/^\d+$/", $_POST['seuil'])) {
        $seuil_error = "Erreur: Le seuil stock du produit ne peut contenir que des nombres.";
        $has_errors = true;
    }

    // Validate Image File
    if (empty($_FILES["image"]["name"])) {
        $img_error = "Erreur: L'image du produit ne peut pas être vide.";
        $has_errors = true;
    }

    // 2. IF NO ERRORS, SAVE TO DATABASE
    if (!$has_errors) {
        $nom_produit = trim($_POST["nom_produit"]);
        $description = trim($_POST["description"]);
        $prix = trim($_POST["prix"]);
        $seuil = trim($_POST["seuil"]);
        $quantite_stock = trim($_POST["quantite_stock"]);
        $id_categorie = $_POST["categorie"]; // Captured from dropdown select element

        // Handle image upload safely
        $image_name = basename($_FILES["image"]["name"]);
        $upload_path = "uploads/" . $image_name;
        move_uploaded_file($_FILES["image"]["tmp_name"], $upload_path);

        // Fixed query containing id_categorie link
        $stm = $db->prepare("INSERT INTO produit (nom_produit, description, prix, quantite_stock, seuil, image, id_categorie) 
                             VALUES (:nom_produit, :description, :prix, :quantite_stock, :seuil, :image, :id_categorie)");
        $stm->execute([
            ":nom_produit" => $nom_produit,
            ":description" => $description,
            ":prix" => $prix,
            ":quantite_stock" => $quantite_stock,
            ":seuil" => $seuil,
            ":image" => $image_name,
            ":id_categorie" => $id_categorie
        ]);

        header("Location: liste_produit.php?added");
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
    <title>Ajouter Produit</title>
</head>
<body>

    <h2>Ajouter Produit</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-layout">
            <div class="primary-col">

                <div class="field">
                    <label for="nom_produit">Nom Produit</label>
                    <input type="text" name="nom_produit" value="<?= isset($_POST['nom_produit']) ? htmlspecialchars($_POST['nom_produit']) : ''; ?>">
                    <?= isset($nom_error) ? "<span class='error'>$nom_error</span>" : ""; ?>
                </div>

                <div class="field">
                    <label for="categorie">Categorie</label><br>
                    <select name="categorie">
                        <?php
                            // NOTE: Changed table to 'categories' to match your earlier schema setup
                            $stm_c = $db->prepare("SELECT * FROM categories");
                            $stm_c->execute();
                            $categories = $stm_c->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($categories as $f) {
                                echo "<option value='{$f['id_categorie']}'>{$f['nom_categorie']}</option>";
                            }
                        ?>
                    </select>
                </div>

                <div class="field">
                    <label for="description">Description</label>
                    <textarea name="description" rows="10"><?= isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                    <?= isset($desc_error) ? "<span class='error'>$desc_error</span>" : " "; ?>
                </div>

                <div class="field">
                    <label for="prix">Prix</label>
                    <input type="number" step="0.01" name="prix" value="<?= isset($_POST['prix']) ? htmlspecialchars($_POST['prix']) : ''; ?>">
                    <?= isset($prix_error) ? "<span class='error'>$prix_error</span>" : ""; ?>
                </div>

            </div>

            <div class="extra-col">

                <div class="field">
                    <label for="quantite_stock">Quantite Stock</label>
                    <input type="number" name="quantite_stock" value="<?= isset($_POST['quantite_stock']) ? htmlspecialchars($_POST['quantite_stock']) : ''; ?>">
                    <?= isset($qty_error) ? "<span class='error'>$qty_error</span>" : ""; ?>
                </div>

                <div class="field">
                    <label for="seuil">Seuil</label>
                    <input type="number" name="seuil" value="<?= isset($_POST['seuil']) ? htmlspecialchars($_POST['seuil']) : ''; ?>">
                    <?= isset($seuil_error) ? "<span class='error'>$seuil_error</span>" : ""; ?>
                </div>

                <div class="field">
                    <label for="image">Image</label>
                    <input type="file" name="image">
                    <?= isset($img_error) ? "<span class='error'>$img_error</span>" : ""; ?>
                </div>

            </div>
        </div>

        <div class="form-footer">
            <input type="submit" name="envoyer" value="Ajouter">
        </div>
    </form>

</body>
</html>