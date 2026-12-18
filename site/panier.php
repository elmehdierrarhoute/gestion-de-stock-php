<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Mon Panier</title>
</head>
<body>
    <?php require_once("navbar.php"); require_once("CRUD/conexion.php"); require_once("session.php"); ?>

    <?php
        if ($_ == 0) {
            header("Location: login.php");
            exit();
        }

        $id_sortie = $_SESSION["id_sortie"];

        if (isset($_GET["supprimer"])) {
            $id_detail = (int)$_GET["supprimer"];
            $stm = $db->prepare("DELETE FROM detail_sortie_stock WHERE id_detail = :id AND id_sortie = :id_sortie");
            $stm->execute([":id" => $id_detail, ":id_sortie" => $id_sortie]);
            header("Location: panier.php");
            exit();
        }

        if (isset($_POST["modifier"])) {
            $id_detail = (int)$_POST["id_detail"];
            $quantite  = (int)$_POST["quantite"];
            $quantite_stock  = (int)$_POST["quantite_stock"];
            if ($quantite <= 0) {
                $stm = $db->prepare("DELETE FROM detail_sortie_stock WHERE id_detail = :id AND id_sortie = :id_sortie");
                $stm->execute([":id" => $id_detail, ":id_sortie" => $id_sortie]);
            } else {
                if ($quantite <= $quantite_stock) {
                    $stm = $db->prepare("UPDATE detail_sortie_stock SET quantite = :q WHERE id_detail = :id AND id_sortie = :id_sortie");
                    $stm->execute([":q" => $quantite, ":id" => $id_detail, ":id_sortie" => $id_sortie]);
                } else {
                    header("Location: panier.php?error");
                    exit();  
                }
            }
            header("Location: panier.php");
            exit();
        }

        $stm = $db->prepare("
            SELECT d.id_detail, d.quantite, p.nom_produit, p.prix, p.image, p.id_produit, p.quantite_stock
            FROM detail_sortie_stock d
            JOIN produit p ON d.id_produit = p.id_produit
            WHERE d.id_sortie = :id_sortie
        ");
        $stm->execute([":id_sortie" => $id_sortie]);
        $stm->setFetchMode(PDO::FETCH_ASSOC);
        $articles = $stm->fetchAll();

        $total = 0;
        foreach ($articles as $a) {
            $total += $a['prix'] * $a['quantite'];
        }
    ?>

    <div class="panier-wrap">
        <h2 class="panier-title">Mon Panier</h2>
        

        <?php if (empty($articles)){ ?>
            <div class="panier-empty">
                <p>Votre panier est vide.</p>
                <a href="main.php" class="btn-add-cart">Voir les produits</a>
            </div>
        <?php } else { ?>
            <div class="panier-list">
                <?php foreach ($articles as $art){ ?>
                <div class="panier-item">
                    <img class="panier-item__img" src="../admin/uploads/<?= $art['image'] ?>" alt="<?= $art['nom_produit'] ?>">
                    <div class="panier-item__info">
                        <a href="produit.php?id_produit=<?= $art['id_produit'] ?>" class="panier-item__name"><?= $art['nom_produit'] ?></a>
                        <span class="panier-item__prix"><?= $art['prix'] ?> DH</span>
                    </div>
                    <form action="" method="POST" class="panier-item__qty">
                        <input type="hidden" name="id_detail" value="<?= $art['id_detail'] ?>">x
                        <input type="hidden" name="quantite_stock" value="<?= $art['quantite_stock'] ?>">
                        <input type="number" name="quantite" value="<?= $art['quantite'] ?>" min="0" class="qty-input">
                        <input type="submit" name="modifier" value="OK" class="btn-qty">
                    </form>
                    <span class="panier-item__subtotal"><?= number_format($art['prix'] * $art['quantite'], 2) ?> DH</span>
                    <a href="panier.php?supprimer=<?= $art['id_detail'] ?>" class="btn-delete-item">✕</a>
                </div>
                <span class="alert-error"> <?= isset($_GET["error"]) ? "Erreur: Stock insuffisant. Stock disponible:" . $art['quantite_stock'] : "" ?> </span>
                <?php } ?>
            </div>

            <div class="panier-total">
                <span>Total</span>
                <span class="total-amount"><?= number_format($total, 2) ?> DH</span>
            </div>

            <div class="panier-footer">
                <a href="main.php" class="btn-back">← Continuer les achats</a>
            </div>
        <?php } ?>
    </div>

</body>
</html>