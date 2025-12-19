<?php
session_start();
require_once "connexion.php";
$error = "";
if (isset($_POST['login'])) {

    $email = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Tous les champs sont obligatoires";
    } else {

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                if ($user['role'] === 'coach') {
                    header("Location: dash-coach.php");
                } else {
                    header("Location: dash-sportif.php");
                }
                exit;

            } else {
                $error = "Mot de passe incorrect";
            }

        } else {
            $error = "Email introuvable";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    min-height: 100vh;
    background: linear-gradient(135deg, #141e30, #243b55);
    display: flex;
    justify-content: center;
    align-items: center;
}

.container {
    background: #fff;
    padding: 30px;
    width: 100%;
    max-width: 380px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.container h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #243b55;
}

input {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border-radius: 5px;
    border: 1px solid #ccc;
}

button {
    width: 100%;
    padding: 12px;
    background: #243b55;
    border: none;
    color: #fff;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
}

button:hover {
    background: #141e30;
}

.message {
    text-align: center;
    margin-bottom: 10px;
    font-size: 14px;
    color: red;
}

.link {
    text-align: center;
    margin-top: 15px;
}

.link a {
    color: #243b55;
    text-decoration: none;
    font-weight: bold;
}
@media (max-width: 480px) {
    .container {
        margin: 20px;
        padding: 20px;
    }
}
</style>
</head>

<body>

<div class="container">
    <h2>Connexion</h2>

    <?php if ($error): ?>
        <div class="message"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Email">
        <input type="password" name="password" placeholder="Mot de passe">

        <button type="submit" name="login">Se connecter</button>
    </form>

    <div class="link">
        Pas encore de compte ?
        <a href="inscrip.php">Créer un compte</a>
    </div>
</div>

</body>
</html>
