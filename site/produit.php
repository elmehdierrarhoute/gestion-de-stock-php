<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Produit</title>
</head>
<body>
    <?php require_once("navbar.php"); require_once("CRUD/conexion.php"); require_once("session.php"); ?>

    <?php
        if (!isset($_GET["id_produit"])) {
            header("Location: main.php");
            exit();
        }

        function truncate($text, $limit = 10) {
            $words = explode(" ", $text);
            $total_words = count($words);
            if ($total_words <= $limit) {
                return $text;
            } else {
                $short_list = array_slice($words, 0, $limit);
                $short_text = implode(" ", $short_list);
                return $short_text . "...";
            }
        }

        $id_produit = $_GET["id_produit"];

        $stm = $db->prepare("SELECT p.*, c.nom_categorie, c.id_categorie FROM produit p JOIN categories c ON p.id_categorie = c.id_categorie WHERE p.id_produit = :id");
        $stm->execute([":id" => $id_produit]);
        $p = $stm->fetch(PDO::FETCH_ASSOC);

        // Produits similaires (même catégorie, pas le même)
        $stm2 = $db->prepare("SELECT * FROM produit WHERE id_categorie = :cat AND id_produit != :id LIMIT 3");
        $stm2->execute([":cat" => $p['id_categorie'], ":id" => $id_produit]);
        $stm2->setFetchMode(PDO::FETCH_ASSOC);
        $similaires = $stm2->fetchAll();

        $inStock = $p["quantite_stock"] >= $p["seuil"];
        $stockClass = $inStock ? "green" : "red";
        $stockLabel = $inStock ? "En stock" : "Stock bas";

        // Lien panier : connecté → ajouter, sinon → login
        $cart_link = ($_== 1) ? "ajouter_panier.php?id_produit=".$id_produit : "login.php?redirect=produit.php?id_produit=".$id_produit;
    ?>

    <div class="detail-wrap">
        <div class="detail-image">
            <img src="../admin/uploads/<?= $p['image'] ?>" alt="<?= $p['nom_produit'] ?>">
        </div>
        <div class="detail-body">
            <span class="detail-cat"><?= $p['nom_categorie'] ?></span>
            <h1 class="detail-name"><?= $p['nom_produit'] ?></h1>
            <p class="detail-desc"><?= $p['description'] ?></p>
            <div class="detail-meta">
                <span class="detail-price"><?= $p['prix'] ?> DH</span>
                <span class="stock-badge <?= $stockClass ?>"><?= $stockLabel ?> (<?= $p['quantite_stock'] ?>)</span>
            </div>
            <div class="detail-actions">
                <a href="<?= $cart_link ?>" class="btn-add-cart">Ajouter au panier</a>
                <a href="main.php" class="btn-back">← Retour à <?= $p['nom_categorie'] ?></a>
            </div>
        </div>
    </div>

    <?php if (!empty($similaires)): ?>
    <div class="similar-section">
        <h2 class="category-title">Produits similaires</h2>
        <div class="products-grid">
            <?php foreach ($similaires as $L):
                $iS = $L["quantite_stock"] >= $L["seuil"];
            ?>
            <div class="product-card">
                <a href="produit.php?id_produit=<?= $L['id_produit'] ?>" class="product-card__image-wrap">
                    <img src="../admin/uploads/<?= $L['image'] ?>" alt="<?= $L['nom_produit'] ?>">
                </a>
                <div class="product-card__body">
                    <h3 class="product-card__name"><?= $L['nom_produit'] ?></h3>
                    <p class="product-card__desc"><?= truncate($L['description']) ?></p>
                    <div class="product-card__meta">
                        <span class="product-card__price"><?= $L['prix'] ?> DH</span>
                        <span class="stock-badge <?= $iS ? 'green' : 'red' ?>"><?= $iS ? 'En stock' : 'Stock bas' ?></span>
                    </div>
                </div>
                <div class="product-card__actions">
                    <a class="btn btn-view" href="produit.php?id_produit=<?= $L['id_produit'] ?>">Voir</a>
                    <a class="btn btn-cart" href="<?= ($_== 1) ? 'ajouter_panier.php?id_produit='.$L['id_produit'] : 'login.php' ?>">+ Panier</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

</body>
</html>
