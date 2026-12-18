<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Créer un compte</title>
</head>
<body>
    <?php $a = 0; ?>
    <?= (isset($_GET["error"])) ? "<p class='alert alert-error'>Ce client existe déjà !</p>" : "" ?>


    <div class="brand">
        <h2>Créer un compte</h2>
        <p class="subtitle">Remplissez les informations ci-dessous</p>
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
            <label for="telephone">Téléphone</label>
            <input type="text" name="telephone" placeholder="0600000000">
            <?php
                if (isset($_POST["envoyer"])) {
                    if (empty($_POST["telephone"])) {
                        echo "Erreur: Le téléphone ne peut pas être vide.";
                        $a = 1;
                    } elseif (!preg_match("/^\d{10,20}$/", $_POST['telephone'])) {
                        echo "Erreur: Le téléphone ne peut contenir que des chiffres (10-20 chiffres).";
                        $a = 1;
                    }
                }
            ?>
        </div>

        <div class="form-field">
            <label for="adresse">Adresse</label>
            <input type="text" name="adresse" placeholder="12 Rue Hassan II">
            <?php
                if (isset($_POST["envoyer"])) {
                    if (empty($_POST["adresse"])) {
                        echo "Erreur: L'adresse ne peut pas être vide.";
                        $a = 1;
                    } elseif (!preg_match("/^[a-zA-Z\s\d+(\.\d+)]+$/", $_POST['adresse'])) {
                        echo "Erreur: L'adresse contient des caractères invalides.";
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
        <input type="submit" name="envoyer" value="Créer le compte">
        <input type="submit" name="log" value="Déjà un compte ?">
        <input type="submit" name="skip" value="Continuer sans compte">
    </form>

    <?php
        require_once("CRUD/conexion.php");
        session_start();

        if (isset($_POST["log"])) {
            header("Location: login.php");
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
            $nom_client = trim($_POST["nom_client"]);
            $telephone  = trim($_POST["telephone"]);
            $adresse    = trim($_POST["adresse"]);
            $email      = trim($_POST["email"]);

            $stm = $db->prepare("SELECT id_client FROM client WHERE email = :email");
            $stm->execute([":email" => $email]);
            $client = $stm->fetch(PDO::FETCH_ASSOC);

            if ($client) {
                header("Location: signin.php?error");
                exit();
            } else {
                $stm = $db->prepare("INSERT INTO client (nom_client, telephone, adresse, email) VALUES (:nom_client, :telephone, :adresse, :email)");
                $stm->execute([":nom_client" => $nom_client, ":telephone" => $telephone, ":adresse" => $adresse, ":email" => $email]);
                $id_client = $db->lastInsertId();

                // Démarrer la session
                $_SESSION["email"]      = $email;
                $_SESSION["nom_client"] = $nom_client;
                $_SESSION["id_client"]  = $id_client;

                // Créer un panier (sortie_stock) immédiatement
                $stm2 = $db->prepare("INSERT INTO sortie_stock (id_client, date_sortie, statut) VALUES (:id_client, CURDATE(), 'En Cours')");
                $stm2->execute([":id_client" => $id_client]);

                $stm4 = $db->prepare("SELECT id_sortie FROM sortie_stock WHERE id_client = :id_client AND statut = 'En Cours' ORDER BY id_sortie DESC LIMIT 1");
                $stm4->execute([":id_client" => $id_client]);
                $data = $stm4->fetch();

                $_SESSION["id_sortie"] = $data["id_sortie"];

                header("Location: main.php?signedin");
                exit();
            }
        }
    ?>

</body>
</html>
