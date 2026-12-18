<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Store — Accueil</title>
</head>
<body>
    <?php require_once("navbar.php"); ?>

    <?= (isset($_GET["added"])) ? "<p class='alert'>Produit ajouté au panier !</p>" : "" ?>
    <?= (isset($_GET["signedin"])) ? "<p class='alert'>Bienvenue ! Votre panier a été créé.</p>" : "" ?>
    <?= (isset($_GET["loggedin"])) ? "<p class='alert'>Bon retour parmi nous !</p>" : "" ?>

    <?php
        require_once("CRUD/conexion.php");
        require_once("session.php");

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

        

        $cat_active = isset($_GET["categorie"]) ? (int)$_GET["categorie"] : 0;

        $stm = $db->prepare("SELECT * FROM categories ORDER BY nom_categorie");
        $stm->execute();
        $stm->setFetchMode(PDO::FETCH_ASSOC);
        $categories = $stm->fetchAll();

        if ($cat_active > 0) {
            $stm = $db->prepare("SELECT p.*, c.nom_categorie FROM produit p INNER JOIN categories c ON p.id_categorie = c.id_categorie WHERE p.id_categorie = :cat ORDER BY c.nom_categorie, p.nom_produit");
            $stm->execute([":cat" => $cat_active]);
        } else {
            $stm = $db->prepare("SELECT p.*, c.nom_categorie FROM produit p INNER JOIN categories c ON p.id_categorie = c.id_categorie ORDER BY c.nom_categorie, p.nom_produit");
            $stm->execute();
        }
        $stm->setFetchMode(PDO::FETCH_ASSOC);
        $produits = $stm->fetchAll();

        $grouped = [];
        foreach ($produits as $p) {
            $grouped[$p['nom_categorie']][] = $p;
        }

    ?>

    <!-- Filtres catégories -->
    <div class="category-filter">
        <a href="main.php" class="cat-pill <?= $cat_active === 0 ? 'active' : '' ?>">Tout</a>
        <?php foreach ($categories as $cat){ ?>
            <a href="main.php?categorie=<?= $cat['id_categorie'] ?>" class="cat-pill <?= $cat_active === $cat['id_categorie'] ? 'active' : '' ?>">
                <?= $cat['nom_categorie'] ?>
            </a>
        <?php }; ?>
    </div>

    <!-- Produits groupés par catégorie -->
    <?php foreach ($grouped as $nom_cat => $liste){ ?>
        <div class="category-section">
            <h2 class="category-title"><?= $nom_cat ?></h2>
            <div class="products-grid">
                <?php foreach ($liste as $L){
                    $inStock = $L["quantite_stock"] >= $L["seuil"];
                    $stockClass = $inStock ? "green" : "red";
                    $stockLabel = $inStock ? "En stock" : "Stock bas";
                ?>
                <a class="product-card" href="produit.php?id_produit=<?= $L['id_produit'] ?>">
                    <span class="product-card__image-wrap">
                        <img src="../admin/uploads/<?= $L['image'] ?>" alt="<?= $L['nom_produit'] ?>">
                    </span>
                    <div class="product-card__body">
                        <h3 class="product-card__name"><?= $L['nom_produit'] ?></h3>
                        <p class="product-card__desc"><?= truncate($L['description']) ?></p>
                        <div class="product-card__meta">
                            <span class="product-card__price"><?= $L['prix'] ?> DH</span>
                            <span class="stock-badge <?= $stockClass ?>">
                                <?= $stockLabel ?> (<?= $L['quantite_stock'] ?>)
                            </span>
                        </div>
                        <span class="product-card__seuil">Seuil : <?= $L['seuil'] ?></span>
                    </div>
                </a>
                <?php }; ?>
            </div>
        </div>
    <?php }; ?>

    <?php if (empty($grouped)): ?>
        <p style="text-align:center; color: var(--text-muted); margin-top:3rem;">Aucun produit dans cette catégorie.</p>
    <?php endif; ?>

</body>
</html>