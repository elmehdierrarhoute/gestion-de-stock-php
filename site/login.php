<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Connexion</title>
</head>
<body>
    <?php $a = 0; ?>
    <?= (isset($_GET["error"])) ? "<p class='alert alert-error'>Aucun compte trouvé avec cet email ou ce nom !</p>" : "" ?>

    <div class="brand">
        <h2>Se connecter</h2>
        <p class="subtitle">Accédez à votre panier</p>
    </div>

    <form action="" method="POST">
        <div class="form-field">
            <label for="nom_client">Nom Client</label>
            <input type="text" name="nom_client" placeholder="Ahmed Alami">
            <?php
                if (isset($_POST["envoyer"])) {
                    if (empty($_POST["nom_client"])) {
                        echo "Erreur: Le nom du client ne peut pas être vide.";
                        $a = 1;
                    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $_POST['nom_client'])) {
                        echo "Erreur: Le nom du client ne peut contenir que des lettres.";
                        $a = 1;
                    }
                }
            ?>
        </div>

        <div class="form-field">
            <label for="email">Email</label>
            <input type="text" name="email" placeholder="ahmed@example.com">
            <?php
                if (isset($_POST["envoyer"])) {
                    if (empty($_POST["email"])) {
                        echo "Erreur: L'email ne peut pas être vide.";
                        $a = 1;
                    } elseif (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $_POST['email'])) {
                        echo "Erreur: L'email contient des caractères invalides.";
                        $a = 1;
                    }
                }
            ?>
        </div>

        <div class="form-divider"></div>
        <input type="submit" name="envoyer" value="Se connecter">
        <input type="submit" name="sign" value="Créer un compte">
        <input type="submit" name="skip" value="Continuer sans compte">
    </form>

    <?php
        require_once("CRUD/conexion.php");
        session_start();

        if (isset($_POST["sign"])) {
            header("Location: signin.php");
            exit();
        }

        if (isset($_POST["skip"])) {
            header("Location: main.php");
            exit();
        }

        if ($a === 1) {
            die();
        }

        if (isset($_POST["envoyer"])) {
            $email = trim($_POST["email"]);
            $nom_client = trim($_POST["nom_client"]);

            $stm = $db->prepare("SELECT id_client FROM client WHERE email = :email AND nom_client = :nom_client");
            $stm->execute([":email" => $email, ":nom_client" => $nom_client]);
            $client = $stm->fetch(PDO::FETCH_ASSOC);

            if ($client) {
                $_SESSION["email"] = $email;
                $_SESSION["nom_client"] = $nom_client;
                
                $_SESSION["id_client"] = $client["id_client"];

                // Check if client already has an active sortie
                $stm2 = $db->prepare("SELECT id_sortie FROM sortie_stock WHERE id_client = :id_client AND statut = 'En Cours' ORDER BY id_sortie DESC LIMIT 1");
                $stm2->execute([":id_client" => $client["id_client"]]);
                $sortie = $stm2->fetch(PDO::FETCH_ASSOC);

                if ($sortie) {
                    // Reuse existing sortie
                    $_SESSION["id_sortie"] = $sortie["id_sortie"];
                } else {
                    // No active sortie found, create a new one
                    $stm3 = $db->prepare("INSERT INTO sortie_stock (id_client, date_sortie, statut) VALUES (:id_client, CURDATE(), 'En Cours')");
                    $stm3->execute([":id_client" => $client["id_client"]]);

                    $stm4 = $db->prepare("SELECT id_sortie FROM sortie_stock WHERE id_client = :id_client AND statut = 'En Cours' ORDER BY id_sortie DESC LIMIT 1");
                    $stm4->execute([":id_client" => $client["id_client"]]);
                    $data = $stm4->fetch();

                    $_SESSION["id_sortie"] = $data["id_sortie"];
                }

                header("Location: main.php?loggedin");
                exit();
            } else {
                header("Location: login.php?error");
                exit();                
            }
        }
    ?>
</body>
</html>
