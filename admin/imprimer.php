<?php
require_once('CRUD/conexion.php');

// Get ID from URL
if (isset($_GET['id_sortie'])) {
    $id = $_GET['id_sortie'];
}

// Get sortie + client info
$stmt = $db->prepare("
    SELECT s.id_sortie, s.date_sortie, s.statut,
           c.nom_client, c.telephone, c.adresse, c.email
    FROM sortie_stock s
    JOIN client c ON c.id_client = s.id_client
    WHERE s.id_sortie = ?
");
$stmt->execute([$id]);
$sortie = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$sortie) {
    die('Commande introuvable.');
}

// Get products
$stmt2 = $db->prepare("
    SELECT d.quantite, p.nom_produit, p.description, p.prix, p.id_produit
    FROM detail_sortie_stock d
    JOIN produit p ON p.id_produit = d.id_produit
    WHERE d.id_sortie = ?
");
$stmt2->execute([$id]);
$details = $stmt2->fetchAll(PDO::FETCH_ASSOC);

// Calculate totals
$tva_rate  = 0.20;
$total_ht  = 0;

foreach ($details as $row) {
    $total_ht += $row['prix'] * $row['quantite'];
}

$total_tva = $total_ht * $tva_rate;
$total_ttc = $total_ht + $total_tva;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture #<?= $sortie['id_sortie'] ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #333;
        }

        h1 {
            color: #232f3e;
            border-bottom: 3px solid orange;
            padding-bottom: 8px;
        }

        .info-section {
            display: flex;
            gap: 40px;
            margin: 20px 0;
        }

        .info-box {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
            min-width: 220px;
        }

        .info-box h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            border-bottom: 2px solid orange;
            padding-bottom: 4px;
        }

        .info-box p {
            margin: 4px 0;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        thead {
            background-color: #232f3e;
            color: white;
        }

        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            font-size: 13px;
        }

        th { text-align: left; }
        .r { text-align: right; }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .totals {
            text-align: right;
            margin-top: 15px;
            font-size: 14px;
        }

        .totals p {
            margin: 5px 0;
        }

        .total-ttc {
            font-size: 18px;
            font-weight: bold;
            color: #232f3e;
        }

        .statut {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        .statut-livree   { background: #e6f4ea; color: #1a7f3c; }
        .statut-en_cours { background: #fff3e0; color: #e65c00; }
        .statut-annulee  { background: #fce8e8; color: #c62828; }

        .footer {
            margin-top: 30px;
            border-top: 1px solid #ddd;
            padding-top: 15px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>

<h1>Facture N° FAC-<?= str_pad($sortie['id_sortie'], 6, '0', STR_PAD_LEFT) ?></h1>

<div class="info-section">
    <div class="info-box">
        <h3>Vendu par</h3>
        <p><strong>Votre Société SARL</strong></p>
        <p>123 Rue du Commerce, Casablanca</p>
        <p>Tél : +212 5 22 00 00 00</p>
    </div>

    <div class="info-box">
        <h3>Client</h3>
        <p><strong><?= htmlspecialchars($sortie['nom_client']) ?></strong></p>
        <p><?= htmlspecialchars($sortie['adresse']) ?></p>
        <p>Tél : <?= htmlspecialchars($sortie['telephone']) ?></p>
        <p>Email : <?= htmlspecialchars($sortie['email']) ?></p>
    </div>

    <div class="info-box">
        <h3>Commande</h3>
        <p>Date : <?= date('d/m/Y', strtotime($sortie['date_sortie'])) ?></p>
        <p>
            Statut :
            <span class="statut statut-<?= $sortie['statut'] ?>">
                <?= $sortie['statut'] ?>
            </span>
        </p>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Produit</th>
            <th class="r">Prix unitaire</th>
            <th class="r">Quantité</th>
            <th class="r">Montant HT</th>
            <th class="r">TVA (20%)</th>
            <th class="r">Total TTC</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($details as $i => $row):
            $ht  = $row['prix'] * $row['quantite'];
            $tva = $ht * $tva_rate;
            $ttc = $ht + $tva;
        ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($row['nom_produit']) ?></td>
            <td class="r"><?= number_format($row['prix'], 2) ?> DH</td>
            <td class="r"><?= $row['quantite'] ?></td>
            <td class="r"><?= number_format($ht, 2) ?> DH</td>
            <td class="r"><?= number_format($tva, 2) ?> DH</td>
            <td class="r"><strong><?= number_format($ttc, 2) ?> DH</strong></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="totals">
    <p>Total HT : <?= number_format($total_ht, 2) ?> DH</p>
    <p>TVA (20%) : <?= number_format($total_tva, 2) ?> DH</p>
    <p class="total-ttc">Total TTC : <?= number_format($total_ttc, 2) ?> DH</p>
</div>

<div class="footer">
    <p>Merci pour votre commande.</p>
</div>
<script>
    window.print();
    window.location.href = "liste_sorties.php";
</script>
</body>
</html>