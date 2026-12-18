<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Log In</title>
    <style>
        body {
            justify-content: center;
            align-items: center;
            background: #f1f5f9;
        }

        .login-wrapper {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
        }

        .login-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 2rem 2rem 1.75rem;
        }

        .login-card h2 {
            font-size: 22px;
            margin-bottom: 4px;
            border-bottom: none;
            padding-bottom: 0;
        }

        .login-card .subtitle {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 1.5rem;
            display: block;
        }

        .login-card label {
            margin-top: 12px;
        }

        .login-card input[type="text"],
        .login-card input[type="password"] {
            max-width: 100%;
            width: 100%;
        }

        .login-card .form-divider {
            height: 1px;
            background: #e2e8f0;
            margin: 1.5rem 0 1rem;
        }

        .login-card input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-top: 0;
            background: #1e293b;
        }

        .login-card input[type="submit"]:hover {
            background: #334155;
        }

        .login-card p.alert {
            margin-bottom: 1.25rem;
            background-color: #fee2e2;
            color: #b91c1c;
            font-weight: 500;
        }

        .error-text {
            font-size: 12px;
            color: #ef4444;
            margin-top: 4px;
            display: block;
        }
    </style>
</head>

<body>
    <?php $a = 0; ?>

    <div class="login-wrapper">
        <div class="login-card">

            <h2>Log in</h2>
            <span class="subtitle">Remplissez les informations ci-dessous</span>

            <?= (isset($_GET["error"])) ? "<p class='alert'>Aucun compte trouvé avec ce mot de passe ou ce nom.</p>" : "" ?>

            <form action="" method="POST">
                <div class="form-field">
                    <label for="login">Nom Login</label>
                    <input type="text" name="login" id="login" placeholder="Ahmedy Ahmed"
                        value="<?= isset($_POST['login']) ? htmlspecialchars($_POST['login']) : '' ?>">
                    <?php
                        if (isset($_POST["envoyer"])) {
                            if (empty($_POST["login"])) {
                                echo "<span class='error-text'>Le nom du user ne peut pas être vide.</span>";
                                $a = 1;
                            } elseif (!preg_match("/^[a-zA-Z\s]+$/", $_POST['login'])) {
                                echo "<span class='error-text'>Le nom ne peut contenir que des lettres.</span>";
                                $a = 1;
                            }
                        }
                    ?>
                </div>

                <div class="form-field">
                    <label for="password">Mot de passe</label>
                    <input type="password" name="password" id="password" placeholder="••••••••">
                    <?php
                        if (isset($_POST["envoyer"])) {
                            if (empty($_POST["password"])) {
                                echo "<span class='error-text'>Le mot de passe ne peut pas être vide.</span>";
                                $a = 1;
                                
                            }
                        }
                    ?>
                </div>

                <div class="form-divider"></div>

                <input type="submit" name="envoyer" value="Se connecter">
            </form>

        </div>
    </div>

    <?php
        require_once("CRUD/conexion.php");

        if ($a === 1) {
            die();
        }

        if (isset($_POST["envoyer"])) {
            $password = trim($_POST["password"]);
            $login    = htmlspecialchars(trim($_POST["login"]));

            $stm = $db->prepare("SELECT id_user FROM user WHERE password = :password AND login = :login");
            $stm->execute([":password" => $password, ":login" => $login]);
            $user = $stm->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                
                session_start();
                $_SESSION['login']    = $login;
                $_SESSION['password'] = $password;
                header("Location: main.php");
                exit();
            } else {
                header("Location: login.php?error");
                exit();
            }
        }
    ?>
</body>
</html>