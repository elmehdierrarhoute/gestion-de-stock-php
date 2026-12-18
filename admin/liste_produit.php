<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Liste Produit</title>
</head>
<body>

    <?php 
    require_once("navbar.php");
    require_once("CRUD/conexion.php");
    require_once("session.php");
    if (isset($_GET["id_categorie"])) {
        $id_c = $_GET["id_categorie"];
    } else {
        $id_c = '';
    }
    ?>
    <h2>Liste Produit</h2>
    <?= (isset($_GET["modified"])) ? "<p class='alert'> Modifié avec succées !! </p>" : "" ?>    
    <?= (isset($_GET["deleted"])) ? "<p class='alert'> Supprimer avec succées !! </p>" : "" ?>    
    <?= (isset($_GET["added"])) ? "<p class='alert'> Ajouter avec succées !! </p>" : "" ?>    
    <form action="" method="POST">
        <input type="submit" name="ajouter" value="Ajouter">
        <select name="categorie">
            <?php
                $stm_c = $db->prepare("SELECT * FROM categories");
                $stm_c->execute();
                $categories = $stm_c->fetchAll(PDO::FETCH_ASSOC);
                foreach ($categories as $f) {
                    ($f['id_categorie'] == $id_c) ? $s='selected' : $s='';
                    echo "<option value='{$f['id_categorie']}' $s>{$f['nom_categorie']}</option>";
                }
            ?>
        </select>
    </form>

    <?php 


        if (isset($_POST["ajouter"])) {
            header("Location: ajouter_produit.php");
            exit();
        }



        function truncate($text, $limit = 10) {
            // 1. Cut the sentence into a list of individual words
            $words = explode(" ", $text);

            // 2. Count the words in our list
            $total_words = count($words);

            // 3. The Decision Fork
            if ($total_words <= $limit) {
                // If the text is short enough, exit the function and return the original text
                return $text;
            } else {
                // Otherwise, cut the list down to the limit
                $short_list = array_slice($words, 0, $limit);

                // Glue the short list back into a sentence
                $short_text = implode(" ", $short_list);

                // Stick the "..." on the end and send it back
                return $short_text . "...";
            }
        }

        

        if (isset($_GET["id_produit"])) {
            $id_produit = $_GET["id_produit"];
            $stm = $db->prepare("DELETE FROM produit WHERE id_produit = :x");
            $stm->execute([":x" => $id_produit]);
            header("Location: liste_produit.php?deleted");
            exit();
        }

        

        $stm=$db->prepare("select p.*, c.nom_categorie from produit p left join categories c on c.id_categorie=p.id_categorie");
        $stm->execute ();
        $stm->setFetchMode(PDO::FETCH_ASSOC);
        $data=$stm->fetchAll();

        $table="<table border='1'>";
        $table.="<tr>
                    <td>Nom Produit</td>
                    <td>Categorie</td>
                    <td>Description</td>
                    <td>Prix</td>
                    <td>Seuil</td>
                    <td>Quantite Stock</td>
                    <td>Image</td>
                    <td>Action</td>
                </tr>";


        foreach($data as $L){
            if ($L["quantite_stock"]>=$L["seuil"]) {
                $table.="<tr>
                    <td>$L[nom_produit]</td>       
                    <td>$L[nom_categorie]</td>       
                    <td><a href='description.php?id_produit=$L[id_produit]'>" . truncate($L['description']) . "</a></td>      
                    <td>$L[prix]</td>       
                    <td>$L[seuil]</td>       
                    <td><p class='green'> $L[quantite_stock] </p></td>    
                    <td>
                        <a href='voir_photo.php?id_produit=$L[id_produit]'>
                            <img src='uploads/$L[image]' width='60' height='60' style='object-fit:cover;'>
                        </a>
                    </td>   
                    <td>
                            <a class='btn btn-delete' href='liste_produit.php?id_produit=$L[id_produit]' onclick='return confirm(\"Voulez-vous supprimer ce produit ?\")'>Supprimer</a>
                            <a class='btn btn-edit' href='modifier_produit.php?id_produit=$L[id_produit]&id_categorie=$L[id_categorie]'>Modifier</a>
                    </td>
                    </tr>";
                } elseif ($L["quantite_stock"]<$L["seuil"]){
            $table.="<tr>
                <td>$L[nom_produit]</td>       
                <td>$L[nom_categorie]</td>       
                <td><a href='description.php?id_produit=$L[id_produit]'>" . truncate($L['description']) . "</a></td>        
                <td>$L[prix]</td>  
                <td>$L[seuil]</td>      
                <td><p class='red'> $L[quantite_stock] </p></td>
                <td colspan>
                    <a href='voir_photo.php?id_produit=$L[id_produit]'>
                        <img src='uploads/$L[image]' width='60' height='60' style='object-fit:cover;'>
                    </a>
                </td>       
                <td>
                        <a class='btn btn-delete' href='liste_produit.php?id_produit=$L[id_produit]' onclick='return confirm(\"Voulez-vous supprimer ce produit ?\")'>Supprimer</a>
                        <a class='btn btn-edit' href='modifier_produit.php?id_produit=$L[id_produit]&id_categorie=$L[id_categorie]'>Modifier</a>
                </td>
                </tr>";
        }
        }   
        $table.="</table>";
        echo $table;
    


    ?>


</body>
</html>