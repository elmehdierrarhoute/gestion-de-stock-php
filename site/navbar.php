<nav class="navbar">
  <div class="navbar__brand">
    <div class="navbar__logo">
      <i class="ti ti-bolt"></i>
    </div>
    <a href="main.php" style="text-decoration:none;"><span>Store</span></a>
  </div>

  <div class="navbar__links">
    <!-- liens optionnels -->
  </div>

  <div class="navbar__right">
    <?php
    require_once('session.php');
    if ($_ == 1) {
        // Compter les articles dans le panier
        $cart_count = 0;
        if (isset($_SESSION["id_sortie"])) {
            require_once('CRUD/conexion.php');
            $stm = $db->prepare("SELECT SUM(quantite) as total FROM detail_sortie_stock WHERE id_sortie = :id");
            $stm->execute([":id" => $_SESSION["id_sortie"]]);
            $row = $stm->fetch(PDO::FETCH_ASSOC);
            $cart_count = $row["total"] ? (int)$row["total"] : 0;
        }
        echo "<a href='panier.php' class='navbar__cart'>
            🛒 Panier" . ($cart_count > 0 ? " <span class='cart-badge'>{$cart_count}</span>" : "") . "
        </a>";
        echo "<span class='navbar__user'>👤 " . $_SESSION["nom_client"] . "</span>";
        echo "<a href='deconnecter.php' class='navbar__login'>Se déconnecter</a>";
    } else {
        echo "<a href='panier.php' class='navbar__cart'>🛒 Panier</a>";
        echo "<a href='login.php' class='navbar__login'>
            <i class='ti ti-user'></i>
            Se connecter
        </a>";
    }
    ?>
  </div>
</nav>
