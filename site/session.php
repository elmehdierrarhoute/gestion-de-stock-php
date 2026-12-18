<?php
    session_start();
    if (!isset($_SESSION['email']) OR !isset($_SESSION['nom_client'])) {
        $_ = 0;
    } else {
        $_ = 1;
    }
?>
