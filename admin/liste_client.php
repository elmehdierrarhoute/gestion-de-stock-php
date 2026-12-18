<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Liste Client</title>
</head>
<body>
    <?php require_once("navbar.php"); 
    require_once("session.php");
    ?>
    <h2>Liste Client</h2>
    <?= (isset($_GET["modified"])) ? "<p class='alert'> Modifié avec succées !! </p>" : "" ?>    
    <?= (isset($_GET["deleted"])) ? "<p class='alert'> Supprimer avec succées !! </p>" : "" ?>    
    <?= (isset($_GET["added"])) ? "<p class='alert'> Ajouter avec succées !! </p>" : "" ?>  
    <form action="" method="POST">
        <input type="submit" name="ajouter" value="Ajouter">
    </form>
    <?php 
        require_once("CRUD/conexion.php");
        if (isset($_POST["ajouter"])) {
            header("Location: ajouter_client.php");
            exit();
        }

        require_once("CRUD/conexion.php");

        if (isset($_GET["id_client"])) {
            $id_client = $_GET["id_client"];
            $stm = $db->prepare("DELETE FROM client WHERE id_client = :x");
            $stm->execute([":x" => $id_client]);
            header("Location: liste_client.php?deleted");
            exit();
        }

        $stm = $db->prepare("SELECT * FROM client");
        $stm->execute();
        $stm->setFetchMode(PDO::FETCH_ASSOC);
        $data = $stm->fetchAll();

        $table = "<table border='1'>";
        $table .= "<tr>
                <td>ID</td>
                <td>Nom Client</td>
                <td>Telephone</td>
                <td>Adresse</td>
                <td>Email</td>
                <td>Action</td>
                </tr>";

        foreach ($data as $L) {
            $table .= "<tr>
                <td>$L[id_client]</td>
                <td>$L[nom_client]</td>
                <td>$L[telephone]</td>
                <td>$L[adresse]</td>
                <td>$L[email]</td>
                <td>
                    <a class='btn btn-delete' href='liste_client.php?id_client=$L[id_client]' onclick='return confirm(\"Voulez-vous supprimer ce client ?\")'>Supprimer</a>
                    <a class='btn btn-edit' href='modifier_client.php?id_client=$L[id_client]'>Modifier</a>
                    <a class='btn btn-detail' href='ajouter_sortie.php?id_client=$L[id_client]'>Sortie</a>
                </td>
                </tr>";
        }
        $table .= "</table>";
        echo $table;
    ?>
</body>
</html>
