<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Liste Fournisseur</title>
</head>
<body>
    <?php require_once("navbar.php"); 
    require_once("session.php");
    ?>
    <h2>Liste Fournisseur</h2>
    <?= (isset($_GET["modified"])) ? "<p class='alert'> Modifié avec succées !! </p>" : "" ?>    
    <?= (isset($_GET["deleted"])) ? "<p class='alert'> Supprimer avec succées !! </p>" : "" ?>    
    <?= (isset($_GET["added"])) ? "<p class='alert'> Ajouter avec succées !! </p>" : "" ?>   
    <form action="" method="POST">
        <input type="submit" name="ajouter" value="Ajouter">
    </form>
    <?php 
        require_once("CRUD/conexion.php");
        if (isset($_POST["ajouter"])) {
            header("Location: ajouter_fournisseur.php");
            exit();
        }
        if (isset($_POST["retour"])) {
            header("Location: ajouter_fournisseur.php");
            exit();
        }

        require_once("CRUD/conexion.php");

        if (isset($_GET["id_fournisseur"])) {
            $id_fournisseur = $_GET["id_fournisseur"];
            $stm = $db->prepare("DELETE FROM fournisseur WHERE id_fournisseur = :x");
            $stm->execute([":x" => $id_fournisseur]);
            header("Location: liste_fournisseur.php?deleted");
            exit();
        }

        $stm = $db->prepare("SELECT * FROM fournisseur");
        $stm->execute();
        $stm->setFetchMode(PDO::FETCH_ASSOC);
        $data = $stm->fetchAll();

        $table = "<table border='1'>";
        $table .= "<tr>
                <td>ID</td>
                <td>Nom Fournisseur</td>
                <td>Telephone</td>
                <td>Adresse</td>
                <td>Action</td>
                </tr>";

        foreach ($data as $L) {
            $table .= "<tr>
                <td>$L[id_fournisseur]</td>
                <td>$L[nom_fournisseur]</td>
                <td>$L[telephone]</td>
                <td>$L[adresse]</td>
                <td>
                    <a class='btn btn-delete' href='liste_fournisseur.php?id_fournisseur=$L[id_fournisseur]' onclick='return confirm(\"Voulez-vous supprimer ce fournisseur ?\")'>Supprimer</a>
                    <a class='btn btn-edit' href='modifier_fournisseur.php?id_fournisseur=$L[id_fournisseur]'>Modifier</a>
                    <a class='btn btn-detail' href='ajouter_entree.php?id_fournisseur=$L[id_fournisseur]'>Entree</a>
                </td>
                </tr>";
        }
        $table .= "</table>";
        echo $table;
    ?>
</body>
</html>
