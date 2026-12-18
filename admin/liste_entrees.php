<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Liste Entrees</title>
</head>
<body>    
    <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <?php require_once("navbar.php"); 
    require_once("session.php");
    ?>
    <h2>Liste Entrees de Stock</h2>
    <?= (isset($_GET["modified"])) ? "<p class='alert'> Modifié avec succées !! </p>" : "" ?>    
    <?= (isset($_GET["deleted"])) ? "<p class='alert'> Supprimer avec succées !! </p>" : "" ?>    
    <?= (isset($_GET["added"])) ? "<p class='alert'> Ajouter avec succées !! </p>" : "" ?> 
    <form action="" method="POST">
        <input type="submit" name="ajouter" value="Ajouter">
    </form>
    <?php 
        require_once("CRUD/conexion.php");
        if (isset($_POST["ajouter"])) {
            header("Location: ajouter_entree.php");
            exit();
        }
        require_once("CRUD/conexion.php");
        if (isset($_GET["id_entree"])) {
            $id_entree = $_GET["id_entree"];
            $stm = $db->prepare("DELETE FROM entree_stock WHERE id_entree = :x");
            $stm->execute([":x" => $id_entree]);
            header("Location: liste_entrees.php?deleted");
            exit();
        }

        if (isset($_GET['valider'])) {
            $id_entree = $_GET['valider'];
    
            $stm = $db->prepare("SELECT id_produit, quantite FROM detail_entree_stock WHERE id_entree = :x");
            $stm->execute([":x" => $id_entree]);
            $details = $stm->fetchAll(PDO::FETCH_ASSOC);
    
            foreach ($details as $d) {
                $stmt = $db->prepare("UPDATE produit SET quantite_stock = quantite_stock + :quantite WHERE id_produit = :id_produit");
                $stmt->execute([":quantite" => $d['quantite'], ":id_produit" => $d['id_produit']]);
            }
    
            $stm = $db->prepare("UPDATE entree_stock SET Statut = 'Validé' WHERE id_entree = :x");
            $stm->execute([":x" => $id_entree]);
    
            header("Location: liste_entrees.php");
            exit();
        }

        if (isset($_GET['annuler'])) {
            $stm = $db->prepare("UPDATE entree_stock SET Statut = 'Annulé' WHERE id_entree = :x");
            $stm->execute([":x" => $_GET['annuler']]);
            header("Location: liste_entrees.php");
            exit();
        }

        if (isset($_GET['retourner'])) {
            $stm = $db->prepare("UPDATE entree_stock SET Statut = 'En Cours' WHERE id_entree = :x");
            $stm->execute([":x" => $_GET['retourner']]);
            header("Location: liste_entrees.php");
            exit();
        }
         
        

        $stm = $db->prepare("SELECT e.id_entree, e.date_entree, e.Statut, f.nom_fournisseur 
                              FROM entree_stock e 
                              JOIN fournisseur f ON e.id_fournisseur = f.id_fournisseur");
        $stm->execute();
        $stm->setFetchMode(PDO::FETCH_ASSOC);
        $data = $stm->fetchAll();

        $table = "<table border='1'>";
        $table .= "<tr>
                <td>ID Entree</td>
                <td>Date Entree</td>
                <td>Nom Fournisseur</td>
                <td>Statut</td>
                <td>Action</td>
                </tr>";

foreach ($data as $L) {
    $statut = $L['Statut'];
    $action="";

    if ($statut == 'En Cours') {
        $action = "
            <li><a class='dropdown-item' href='modifier_entree.php?id_entree=$L[id_entree]'>✏️ Modifier</a></li>
            <li><a class='dropdown-item text-danger' href='liste_entrees.php?id_entree=$L[id_entree]' onclick='return confirm(\"Voulez-vous supprimer cette entree ?\")'>🗑️ Supprimer</a></li>
            <li><a class='dropdown-item' href='ajouter_detail_entree.php?id_entree=$L[id_entree]'>🔍 Détails</a></li>
            <li><hr class='dropdown-divider'></li>
            <li><a class='dropdown-item text-success' href='liste_entrees.php?valider=$L[id_entree]'>✅ Valider</a></li>
            <li><a class='dropdown-item text-secondary' href='liste_entrees.php?annuler=$L[id_entree]'>❌ Annuler</a></li>
        ";
    } elseif ($statut == 'Validé') {
        $action = "<li><span class='dropdown-item text-success disabled'>✔️ Validé</span></li>";
        $action .= "<li><a class='dropdown-item text-secondary' href='imprimer.php?id_entree=$L[id_entree]'>❌ Imprimer</a></li>";
    } elseif ($statut == 'Annulé') {
        $action = "
            <li><a class='dropdown-item' href='liste_entrees.php?retourner=$L[id_entree]'>🔄 Retourner en cours</a></li>
            <li><a class='dropdown-item text-danger' href='liste_entrees.php?id_entree=$L[id_entree]'>🗑️ Supprimer</a></li>
        ";
    }

    $table .= "<tr>
            <td>$L[id_entree]</td>
            <td>$L[date_entree]</td>
            <td>$L[nom_fournisseur]</td>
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

        echo $table;
    ?>

</body>
</html