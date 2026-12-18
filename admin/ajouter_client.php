<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Ajouter Client</title>
</head>
<body>
    <?php 
        require_once("navbar.php");
        require_once("session.php");
    ?>
    <h2>Ajouter Client</h2>

    <form action="" method="POST" onsubmit="return valider()">

        <label>Nom Client</label><br>
        <input type="text" name="nom_client" id="nom_client"
               value="<?= isset($_POST['nom_client']) ? $_POST['nom_client'] : ''; ?>"
               oninput="checkNom()"><br>
        <span id="msg_nom" class="error"></span><br><br>

        <label>Téléphone</label><br>
        <input type="text" name="telephone" id="telephone"
               value="<?= isset($_POST['telephone']) ? $_POST['telephone'] : ''; ?>"
               oninput="checkTel()"><br>
        <span id="msg_tel" class="error"></span><br><br>

        <label>Adresse</label><br>
        <input type="text" name="adresse" id="adresse"
               value="<?= isset($_POST['adresse']) ? $_POST['adresse'] : ''; ?>"
               oninput="checkAdr()"><br>
        <span id="msg_adr" class="error"></span><br><br>

        <label>Email</label><br>
        <input type="text" name="email" id="email"
               value="<?= isset($_POST['email']) ? $_POST['email'] : ''; ?>"
               oninput="checkEmail()"><br>
        <span id="msg_email" class="error"></span><br><br>

        <input type="submit" name="envoyer" value="Ajouter">
    </form>

    <script>
        var nom_client = document.getElementById("nom_client");
        var telephone = document.getElementById("telephone");
        var adresse = document.getElementById("adresse");
        var email = document.getElementById("email");

        var msg_nom = document.getElementById("msg_nom");
        var msg_tel = document.getElementById("msg_tel");
        var msg_adr = document.getElementById("msg_adr");
        var msg_email = document.getElementById("msg_email");

        var ok;

        function checkNom() {
            if (nom_client.value == "") {
                nom_client.style = "border-color:red";
                msg_nom.innerHTML = "Le nom ne peut pas être vide.";
                ok = false;
            } else if (!/^[a-zA-Z\s]+$/.test(nom_client.value)) {
                nom_client.style = "border-color:blue";
                msg_nom.innerHTML = "Seulement des lettres.";
                ok = false;
            } else {
                nom_client.style = "border-color:green";
                msg_nom.innerHTML = "";
            }
        }

        function checkTel() {
            if (telephone.value == "") {
                telephone.style = "border-color:red";
                msg_tel.innerHTML = "Le téléphone ne peut pas être vide.";
                ok = false;
            } else if (telephone.value.length !== 10) {
                telephone.style = "border-color:yellow";
                msg_tel.innerHTML = "Le nombre doit comporter 10 chiffres.";
                ok = false;
            } else {
                telephone.style = "border-color:green";
                msg_tel.innerHTML = "";
            }
        }

        function checkAdr() {
            if (adresse.value == "") {
                adresse.style = "border-color:red";
                msg_adr.innerHTML = "L'adresse ne peut pas être vide.";
                ok = false;
            } else if (!/^[a-zA-Z\s\d.]+$/.test(adresse.value)) {
                adresse.style = "border-color:blue";
                msg_adr.innerHTML = "Caractères invalides.";
                ok = false;
            } else {
                adresse.style = "border-color:green";
                msg_adr.innerHTML = "";
            }
        }

        function checkEmail() {
            if (email.value == "") {
                email.style = "border-color:red";
                msg_email.innerHTML = "L'email ne peut pas être vide.";
                ok = false;
            } else if (!/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/.test(email.value)) {
                email.style = "border-color:blue";
                msg_email.innerHTML = "Format invalide ex: test@gmail.com";
                ok = false;
            } else {
                email.style = "border-color:green";
                msg_email.innerHTML = "";
            }
        }

        function valider() {
            ok = true;
            checkNom();
            checkTel();
            checkAdr();
            checkEmail();
            if (ok==false){
                alert("Votre input n'est pas correct.")
            }
            return ok;
        }
    </script>

    <?php
        require_once("CRUD/conexion.php");

        if (isset($_POST["envoyer"])) {
            $nom_client = trim($_POST["nom_client"]);
            $telephone  = trim($_POST["telephone"]);
            $adresse    = trim($_POST["adresse"]);
            $email      = trim($_POST["email"]);
            $stm = $db->prepare("INSERT INTO client (nom_client,telephone,adresse,email) VALUES(:nom_client,:telephone,:adresse,:email)");
            $stm->execute([":nom_client" => $nom_client, ":telephone" => $telephone, ":adresse" => $adresse, ":email" => $email]);
            header("Location: liste_client.php?added");
            exit();
        }
    ?>
</body>
</html>