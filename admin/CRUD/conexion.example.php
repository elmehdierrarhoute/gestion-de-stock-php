<?php
$dsn = "mysql:host=localhost;dbname=YOUR_DB_NAME";
$user = "YOUR_DB_USER";
$pass = "YOUR_DB_PASSWORD";

try {
    $db = new PDO($dsn,$user,$pass);
}
 catch (PDOException $e) {
    die('Erreur :' . $e->getMessage());
}
?>