<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Liste Entree</title>
</head>
<body>

    <?php require_once("navbar.php"); require_once("CRUD/conexion.php"); $a=0; require_once("session.php");?>
    
    <?php
        if (isset($_GET['detail_id'])) {
        $id = $_GET['detail_id'];
        $stm = $db->prepare("
            SELECT ds.id_detail, ds.id_sortie, ds.quantite, p.nom_produit
            FROM detail_sortie_stock ds
            JOIN produit p ON ds.id_produit = p.id_produit
            WHERE ds.id_sortie = :x
        ");
        $stm->execute([":x" => $id]);
        $stm->setFetchMode(PDO::FETCH_ASSOC);
        $data = $stm->fetchAll();

        if (empty($data)) {
            echo "<p>Aucun détail ajouté pour cette sortie.</p>";
        } else {
            $table = "<table border='1'>";
            $table .= "<tr>
                    <td>Produit</td>
                    <td>Quantité</td>
                    </tr>";
            foreach ($data as $L) {
                $table .= "<tr>
                    <td>" . $L['nom_produit'] . "</td>
                    <td>" . $L['quantite'] . "</td>
                    </tr>";
            }
            $table .= "</table>";
            echo $table;
        }
    }
    ?>
</table>
</body>
</html>