<?php
require_once("CRUD/conexion.php");
require_once("session.php");

// Doit être connecté
if ($_ == 0) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["id_produit"])) {
    header("Location: main.php");
    exit();
}

$id_produit =$_GET["id_produit"];
$id_sortie  = $_SESSION["id_sortie"];

// Vérifier si ce produit est déjà dans le panier
$stm = $db->prepare("SELECT id_detail, quantite FROM detail_sortie_stock WHERE id_sortie = :id_sortie AND id_produit = :id_produit");
$stm->execute([":id_sortie" => $id_sortie, ":id_produit" => $id_produit]);
$existing = $stm->fetch(PDO::FETCH_ASSOC);

if ($existing) {
    // Incrémenter la quantité
    $stm = $db->prepare("UPDATE detail_sortie_stock SET quantite = quantite + 1 WHERE id_detail = :id_detail");
    $stm->execute([":id_detail" => $existing["id_detail"]]);
} else {
    // Ajouter une nouvelle ligne
    $stm = $db->prepare("INSERT INTO detail_sortie_stock (id_sortie, id_produit, quantite) VALUES (:id_sortie, :id_produit, 1)");
    $stm->execute([":id_sortie" => $id_sortie, ":id_produit" => $id_produit]);
}

// Retour vers main
header("Location: main.php?added");
exit();
?>
