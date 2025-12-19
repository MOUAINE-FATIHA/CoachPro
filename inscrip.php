<?php
session_start();
require_once "connexion.php";
$error = "";
$success = "";

if (isset($_POST['register'])) {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];
    $role = $_POST['role'];

    if (empty($username) || empty($email) || empty($password) || empty($role)) {
        $error = "Tous les champs sont obligatoires";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $conn->prepare(
            "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $username, $email, $hashedPassword, $role);

        if ($stmt->execute()) {
            $user_id = $stmt->insert_id;



            if ($role === 'coach') {
                $description = $_POST['description'] ?? 'Aucune description';
                $experience_years = $_POST['experience_years'] ?: 0;
                $certifications = $_POST['certifications'] ?? '';
                
                $photo = 'uploads/default.png';
                if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
                    if (!is_dir('uploads')) {
                        mkdir('uploads', 0777, true);
                    }
                    $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
                    $photo = 'uploads/' . uniqid() . '.' . $ext;
                    move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
                }

                $stmt2 = $conn->prepare(
                    "INSERT INTO coach_profiles (user_id, description, experience_years, certifications, photo)
                     VALUES (?, ?, ?, ?, ?)"
                );
                $stmt2->bind_param("isiss", $user_id, $description, $experience_years, $certifications, $photo);
                $stmt2->execute();
            }

            $success = "Inscription réussie ! Vous pouvez vous connecter.";
        } else {
            $error = "Email déjà utilisé";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inscription</title>

<style>
* { box-sizing: border-box; font-family: Arial, sans-serif; }
body { margin:0; min-height:100vh; background: linear-gradient(135deg, #0f2027, #203a43, #2c5364); display:flex; justify-content:center; align-items:center; }
.container { background:#fff; padding:30px; width:100%; max-width:400px; border-radius:10px; box-shadow:0 10px 25px rgba(0,0,0,0.3); }
.container h2 { text-align:center; margin-bottom:20px; color:#203a43; }
input, select, textarea { width:100%; padding:12px; margin:8px 0; border-radius:5px; border:1px solid #ccc; }
textarea { resize: vertical; }
button { width:100%; padding:12px; background:#203a43; border:none; color:white; font-size:16px; border-radius:5px; cursor:pointer; }
button:hover { background:#0f2027; }
.message { text-align:center; margin-bottom:10px; font-size:14px; }
.error { color:red; }
.success { color:green; }
.link { text-align:center; margin-top:15px; }
.link a { color:#203a43; text-decoration:none; font-weight:bold; }
@media (max-width:480px) { .container { margin:20px; padding:20px; } }
#coachFields { display:none; }
</style>

</head>
<body>

<div class="container">
    <h2>Créer un compte</h2>

    <?php if ($error): ?>
        <div class="message error"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="message success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="username" placeholder="Nom d'utilisateur" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mot de passe" required>

        <select name="role" id="role" onchange="toggleCoachFields()" required>
            <option value="">Choisir un rôle</option>
            <option value="sportif">Sportif</option>
            <option value="coach">Coach</option>
        </select>

        
        <div id="coachFields">
            <textarea name="description" placeholder="Description"></textarea>
            <input type="number" name="experience_years" placeholder="Années d'expérience" min="0">
            <input type="text" name="certifications" placeholder="Certifications">
            <input type="file" name="photo">
        </div>

        <button type="submit" name="register">S'inscrire</button>
    </form>

    <div class="link">
        Tu es déjà inscrit ? <a href="log.php">Se connecter</a>
    </div>
</div>

<script>
function toggleCoachFields() {
    var role = document.getElementById('role').value;
    document.getElementById('coachFields').style.display = (role === 'coach') ? 'block' : 'none';
}
</script>

</body>
</html>
