<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Ajouter Fournisseur</title>
</head>
<body>
    <div id="mydiv">
          
    </div>

    <?php require_once("navbar.php"); $a=0; require_once("session.php");?>
    <h2>Ajouter Fournisseur</h2>
    <form action="" method="POST">
        <label for="nom_fournisseur">Nom Fournisseur</label><br>
        <input type="text" id="nom_fournisseur" onkeyup="validerNom()" name="nom_fournisseur" value="<?= isset($_POST['nom_fournisseur']) ? $_POST['nom_fournisseur'] : ''; ?>"><br><br>
        <span id="sp_nom" style="color:red"></span>
        <?php
            if (isset($_POST["envoyer"])) {
                if (empty($_POST["nom_fournisseur"])) {
                    echo "Erreur: Le nom du fournisseur ne peut pas être vide.";
                    $a = 1;
                } elseif (!preg_match("/^[a-zA-Z\s]+$/", $_POST['nom_fournisseur'])) {
                    echo "Erreur: Le nom du fournisseur ne peut contenir que des lettres.";
                    $a = 1;
                }
            }
        ?>

        <label for="telephone">Téléphone</label><br>
        <input type="text" name="telephone" value="<?= isset($_POST['telephone']) ? $_POST['telephone'] : ''; ?>"><br><br>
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

        <label for="adresse">Adresse</label><br>
        <input type="text" name="adresse" value="<?= isset($_POST['adresse']) ? $_POST['adresse'] : ''; ?>"><br><br>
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

        <br>
        <input type="submit" name="envoyer" value="Ajouter">
        <!-- <input type="submit" name="retour" value="Retour"> -->
    </form>
    <?php
    require_once("CRUD/conexion.php");

        // if (isset($_POST["retour"])) {
        //     header("Location: liste_fournisseur.php");
        //     exit();
        // }

        if ($a===1) {
            die();
        }

        if (isset($_POST["envoyer"])) {
            $nom_fournisseur = trim($_POST["nom_fournisseur"]);
            $telephone = trim($_POST["telephone"]);
            $adresse = trim($_POST["adresse"]);
            $stm = $db->prepare("INSERT INTO fournisseur (nom_fournisseur,telephone,adresse) VALUES(:nom_fournisseur,:telephone,:adresse)");
            $stm->execute([":nom_fournisseur" => $nom_fournisseur, ":telephone" => $telephone, ":adresse" => $adresse]);
            header("Location: liste_fournisseur.php?added");
            exit();
        }

    ?>
    <script>

     function validerNom(){
              let a = nom_fournisseur.value;
              if (a.length<4){
                nom_fournisseur.style="border-color:red";
                sp_nom.innerHTML="Erreur";

              }else{
                nom_fournisseur.style="border-color:green";
                sp_nom.innerHTML="";
                mydiv.style="display:none"
              }
    
           mydiv.innerHTML='<h3>bonjour <span> :)</span> </h3><form action="" method="get"><input type="image" src="" alt=""><input type="text"></form>';
            }
  </script>
</body>
</html>