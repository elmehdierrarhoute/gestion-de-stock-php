<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Liste Sorties</title>
</head>
<body>    
    <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <?php require_once("navbar.php"); 
    require_once("session.php");
    ?>
    <h2>Liste Sorties de Stock</h2>
    <?= (isset($_GET["modified"])) ? "<p class='alert'> Modifié avec succées !! </p>" : "" ?>    
    <?= (isset($_GET["deleted"])) ? "<p class='alert'> Supprimer avec succées !! </p>" : "" ?>    
    <?= (isset($_GET["added"])) ? "<p class='alert'> Ajouter avec succées !! </p>" : "" ?> 
    <form action="" method="POST">
        <input type="submit" name="ajouter" value="Ajouter">
    </form>
    <?php 
        require_once("CRUD/conexion.php");
        if (isset($_POST["ajouter"])) {
            header("Location: ajouter_sortie.php");
            exit();
        }

        if (isset($_GET["delete_id"])) {
            $id_sortie = $_GET["delete_id"];
            $stm = $db->prepare("DELETE FROM sortie_stock WHERE id_sortie = :x");
            $stm->execute([":x" => $id_sortie]);
            header("Location: liste_sorties.php?deleted");
            exit();
        }

        if (isset($_GET['valider'])) {
            $id_sortie = $_GET['valider'];

            $stm = $db->prepare("SELECT id_produit, quantite FROM detail_sortie_stock WHERE id_sortie = :x");
            $stm->execute([":x" => $id_sortie]);
            $details = $stm->fetchAll(PDO::FETCH_ASSOC);

            foreach ($details as $d) {
                $stmt = $db->prepare("UPDATE produit SET quantite_stock = quantite_stock - :quantite WHERE id_produit = :id_produit");
                $stmt->execute([":quantite" => $d['quantite'], ":id_produit" => $d['id_produit']]);
            }

            $stm = $db->prepare("UPDATE sortie_stock SET Statut = 'Validé' WHERE id_sortie = :x");
            $stm->execute([":x" => $id_sortie]);

            header("Location: liste_sorties.php");
            exit();
        }

        if (isset($_GET['annuler'])) {
            $stm = $db->prepare("UPDATE sortie_stock SET Statut = 'Annulé' WHERE id_sortie = :x");
            $stm->execute([":x" => $_GET['annuler']]);
            header("Location: liste_sorties.php");
            exit();
        }

        if (isset($_GET['retourner'])) {
            $stm = $db->prepare("UPDATE sortie_stock SET Statut = 'En Cours' WHERE id_sortie = :x");
            $stm->execute([":x" => $_GET['retourner']]);
            header("Location: liste_sorties.php");
            exit();
        }

        $stm = $db->prepare("SELECT s.id_sortie, s.date_sortie, s.Statut, c.nom_client 
                              FROM sortie_stock s 
                              JOIN client c ON s.id_client = c.id_client");
        $stm->execute();
        $stm->setFetchMode(PDO::FETCH_ASSOC);
        $data = $stm->fetchAll();

        $table = "<table border='1'>";
        $table .= "<tr>
                <td>ID Sortie</td>
                <td>Date Sortie</td>
                <td>Nom Client</td>
                <td>Statut</td>
                <td>Action</td>
                </tr>";

        foreach ($data as $L) {
            $statut = $L['Statut'];
            $action = "";

            if ($statut == 'En Cours') {
                $action = "
                    <li><a class='dropdown-item' href='modifier_sortie.php?id_sortie=$L[id_sortie]'>✏️ Modifier</a></li>
                    <li><a class='dropdown-item text-danger' href='liste_sorties.php?delete_id=$L[id_sortie]' onclick='return confirm(\"Voulez-vous supprimer cette sortie ?\")'>🗑️ Supprimer</a></li>
                    <li><a class='dropdown-item' href='ajouter_detail_sortie.php?id_sortie=$L[id_sortie]'>🔍 Détails</a></li>
                    <li><hr class='dropdown-divider'></li>
                    <li><a class='dropdown-item text-success' href='liste_sorties.php?valider=$L[id_sortie]'>✅ Valider</a></li>
                    <li><a class='dropdown-item text-secondary' href='liste_sorties.php?annuler=$L[id_sortie]'>❌ Annuler</a></li>
                ";
            } elseif ($statut == 'Validé') {
                $action = "<li><span class='dropdown-item text-success disabled'>✔️ Validé</span></li>
                <li><a class='dropdown-item' href='imprimer.php?id_sortie=$L[id_sortie]'>🔍 Imprimer</a></li>
                <li><a class='dropdown-item' href='liste_detail_sortie.php?detail_id=$L[id_sortie]'>🔍 Détails</a></li>";

            } elseif ($statut == 'Annulé') {
                $action = "
                    <li><a class='dropdown-item' href='liste_sorties.php?retourner=$L[id_sortie]'>🔄 Retourner en cours</a></li>
                    <li><a class='dropdown-item text-danger' href='liste_sorties.php?delete_id=$L[id_sortie]'>🗑️ Supprimer</a></li>
                ";
            }

            $table .= "<tr>
                    <td>$L[id_sortie]</td>
                    <td>$L[date_sortie]</td>
                    <td>$L[nom_client]</td>
                    <td><span class='statut'>$statut</span></td>
                    <td>
                        <div class='dropdown'>
                            <button class='btn btn-dark btn-sm dropdown-toggle' type='button' data-bs-toggle='dropdown'>
                                Options
                            </button>
                            <ul class='dropdown-menu'>
                                $action
                            </ul>
                        </div>
                    </td>
                    </tr>";
        }

        $table .= "</table>";
        echo $table;
    ?>

</body>
</html>
