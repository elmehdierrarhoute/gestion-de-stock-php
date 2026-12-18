<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Tableau de Bord</title>
</head>
<body>
    <?php
        require_once("navbar.php");
        require_once("session.php");
        require_once("CRUD/conexion.php");
        $stm = $db->prepare("SELECT count(id_produit) as p FROM produit");
        $stm->execute();
        $p = $stm->fetch();

        $stm = $db->prepare("SELECT count(id_fournisseur) as f FROM fournisseur");
        $stm->execute();
        $f = $stm->fetch(); 

        $stm = $db->prepare("SELECT count(id_client) as c FROM client");
        $stm->execute();
        $c = $stm->fetch(); 

        $stm = $db->prepare("SELECT count(id_entree) as e FROM entree_stock");
        $stm->execute();
        $e = $stm->fetch(); 

        $stm = $db->prepare("SELECT count(id_sortie) as s FROM sortie_stock");
        $stm->execute();
        $s = $stm->fetch(); 
    ?>

    <div class="page-wrap">
        <h2>Main</h2>

        <p class="section-label">Gestion</p>
        <div class="dashboard">
            <a href="liste_produit.php" class="dash-card">
                <div class="card-title">Produits (<?= "$p[p]" ?>)</div>
                <div class="card-desc">Gérer le catalogue des produits et les stocks</div>
            </a>
            <a href="liste_fournisseur.php" class="dash-card">
                <div class="card-title">Fournisseurs (<?= "$f[f]" ?>)</div>
                <div class="card-desc">Consulter et modifier les fournisseurs</div>
            </a>
            <a href="liste_client.php" class="dash-card">
                <div class="card-title">Clients (<?= "$c[c]" ?>)</div>
                <div class="card-desc">Consulter et modifier les clients</div>
            </a>
        </div>

        <p class="section-label">Mouvements de Stock</p>
        <div class="dashboard">
            <a href="liste_entrees.php" class="dash-card">
                <div class="card-title">Entrées de Stock (<?= "$e[e]" ?>)</div>
                <div class="card-desc">Enregistrer les réceptions fournisseurs</div>
            </a>
            <a href="liste_sorties.php" class="dash-card">
                <div class="card-title">Sorties de Stock (<?= "$s[s]" ?>)</div>
                <div class="card-desc">Enregistrer les livraisons clients</div>
            </a>
        </div>
    </div>
</body>
</html>
