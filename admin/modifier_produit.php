<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Modifier Produit</title>
</head>
<body>
    <?php require_once("navbar.php"); require("CRUD/conexion.php"); $a=0; require_once("session.php");
        if (isset($_GET["id_produit"]) || isset($_GET["id_categorie"])) {
                $id_categorie = $_GET["id_categorie"];
                $id_produit = $_GET["id_produit"];
                $stm = $db->prepare("SELECT * FROM produit WHERE id_produit = :id_produit");
                $stm->execute(["id_produit"=>$id_produit]);
                $data = $stm->fetch();
            }

                if ($a===1) {
            die();
        }

        if (isset($_POST["modifier"])) {
            $id_produit = $_GET["id_produit"];
            $nom_produit = $_POST["nom_produit"];
            $description = $_POST["description"];
            $prix = $_POST["prix"];
            $quantite_stock = $_POST["quantite_stock"];
            $seuil = $_POST["seuil"];

            if (!empty($_FILES["image"]["name"])) {
                $image_name = basename($_FILES["image"]["name"]);
                $upload_path = "uploads/" . $image_name;
                move_uploaded_file($_FILES["image"]["tmp_name"], $upload_path);
            } else {
                $image_name = $data["image"];
            }

            $stm = $db->prepare("UPDATE produit 
                SET nom_produit = :nom_produit, 
                    description = :description, 
                    prix = :prix, 
                    quantite_stock = :quantite_stock,
                    seuil = :seuil,
                    image = :image
                WHERE id_produit = :id_produit");

            $stm->execute([
                ":nom_produit" => $nom_produit,
                ":description" => $description,
                ":prix" => $prix,
                ":quantite_stock" => $quantite_stock,
                ":seuil" => $seuil,
                ":image" => $image_name,
                ":id_produit" => $id_produit
            ]);
            header("Location: liste_produit.php?modified");
            exit();
        }
    ?>
    <h2>Modifier Produit</h2>

    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-layout">

            <div class="primary-col">

                <div class="field">
                    <label>Nom Produit</label>
                    <input type="text" name="nom_produit" placeholder="Nom du produit" value="<?= $data['nom_produit']?>">
                    <?php 
                        if (isset($_POST["modifier"])) { 
                            if (empty($_POST["nom_produit"])) {
                                echo '<span class="error">Erreur: Le nom du produit ne peut pas être vide.</span>';
                                $a = 1;
                            } 
                            // elseif (!preg_match("/^[a-zA-Z\s]+$/", $_POST['nom_produit'])) {
                            //     echo '<span class="error">Erreur: Le nom du produit ne peut contenir que des lettres.</span>';
                            //     $a = 1;
                            // }
                        }
                    ?>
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
                                ($f['id_categorie'] == $id_categorie) ? $s='selected' : $s='';
                                echo "<option value='{$f['id_categorie']}' $s>{$f['nom_categorie']}</option>";
                            }
                        ?>
                    </select>
                </div>

                <div class="field">
                    <label for="description">Description</label>
                    <textarea name="description" rows="10"><?= $data['description']?></textarea>
                    <?php 
                        if (isset($_POST["modifier"])) { 
                            if (empty($_POST["description"])) {
                                echo '<span class="error">Erreur: La description du produit ne peut pas être vide.</span>';
                                $a = 1;
                            } 
                        }
                    ?>
                </div>

                <div class="field">
                    <label>Prix</label>
                    <input type="number" name="prix" placeholder="Prix du produit" value="<?= $data['prix']?>">
                    <?php 
                        if (isset($_POST["modifier"])) {
                            if (empty($_POST["prix"])) {
                                echo '<span class="error">Erreur: Le prix du produit ne peut pas être vide.</span>';
                                $a = 1;
                            } elseif (!preg_match("/^\d+(\.\d+)?$/", $_POST['prix'])) {
                                echo '<span class="error">Erreur: Le prix du produit ne peut contenir que des nombres.</span>';
                                $a = 1;
                            }
                        }
                    ?>
                </div>

            </div>

            <div class="extra-col">

                <div class="field">
                    <label>Quantite Stock</label>
                    <input type="number" name="quantite_stock" placeholder="Quantite de stock du produit" value="<?= $data['quantite_stock']?>">
                    <?php 
                        if (isset($_POST["modifier"])) {  
                            if (empty($_POST["quantite_stock"])) {
                                echo '<span class="error">Erreur: La quantite stock du produit ne peut pas être vide.</span>';
                                $a = 1;
                            } elseif (!preg_match("/^\d+?$/", $_POST['quantite_stock'])) {
                                echo '<span class="error">Erreur: La quantite stock du produit ne peut contenir que des nombres.</span>';
                                $a = 1;
                            }
                        }
                    ?>
                </div>

                <div class="field">
                    <label>Seuil</label>
                    <input type="number" name="seuil" placeholder="Seuil de stock du produit" value="<?= $data['seuil']?>">
                    <?php 
                        if (isset($_POST["modifier"])) {  
                            if (empty($_POST["seuil"])) {
                                echo '<span class="error">Erreur: Le seuil du produit ne peut pas être vide.</span>';
                                $a = 1;
                            } elseif (!preg_match("/^\d+?$/", $_POST['seuil'])) {
                                echo '<span class="error">Erreur: Le seuil stock du produit ne peut contenir que des nombres.</span>';
                                $a = 1;
                            }
                        }
                    ?>
                </div>

                <div class="field">
                    <label>Image</label>
                    <input type="file" name="image" accept="image/*">
                </div>

            </div>

        </div>

        <div class="form-footer">
            <input type="submit" name="modifier" value="Modifier">
        </div>
    </form>

</body>
</html>