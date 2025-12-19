<?php
session_start();
require_once "connexion.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'sportif') {
    header("Location: log.php");
    exit;
}
$sql = "
    SELECT u.id , u.username , c.description, c.experience_years, c.certifications, c.photo
    FROM users u
    LEFT JOIN coach_profiles c ON u.id = c.user_id
    WHERE u.role='coach'
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Sportif</title>

<style>
* { 
    box-sizing: border-box; 
    font-family: Arial, sans-serif; 
}
body { 
    margin: 0; 
    background: #f4f6f8; 
}
.navbar { 
    background: #203a43; 
    color: white; 
    padding: 15px 20px; 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
}
.navbar h2 { 
    margin: 0; 
}
.navbar a { 
    color: white; 
    text-decoration: none; 
    font-weight: bold; 
}

.container { 
    padding: 20px; 
}
.container h3 { 
    margin-bottom: 20px; 
    color: #203a43; 
}

.coach-grid { 
    display: grid; 
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); 
    gap: 20px; 
}
.coach-card { 
    background: white; 
    border-radius: 10px; 
    box-shadow: 0 5px 15px rgba(0,0,0,0.1); 
    padding: 20px; 
    text-align: center; }
.coach-card img { 
    width: 100px; 
    height: 100px; 
    border-radius: 50%; 
    object-fit: cover; 
    margin-bottom: 10px; 
}
.coach-card h4 { 
    margin: 10px 0 5px; 
}
.coach-card p { 
    font-size: 14px; 
    color: #555; 
}
.coach-card .btn { 
    display: inline-block; 
    margin-top: 10px; 
    padding: 10px 15px; 
    background: #203a43; 
    color: white; 
    text-decoration: none; 
    border-radius: 5px; 
    font-size: 14px; 
}
.coach-card .btn:hover { 
    background: #0f2027; 
}

@media (max-width: 600px) { 
    .navbar { 
        flex-direction: column; 
        text-align: center; 
    } 
}
</style>
</head>

<body>

<div class="navbar">
    <h2>Bienvenue <?= htmlspecialchars($_SESSION['username']) ?></h2>
    <a href="log.php">Déconnexion</a>
</div>

<div class="container">
    <h3>Coachs disponibles</h3>
    <div class="coach-grid">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($coach = $result->fetch_assoc()): ?>
                <div class="coach-card">
                    <img src="<?= $coach['photo'] ? $coach['photo'] : 'default.png' ?>" alt="Coach">
                    <h4><?= htmlspecialchars($coach['username']) ?></h4>
                    <p><?= htmlspecialchars($coach['description'] ?? 'Aucune description') ?></p>
                    <p><strong>Expérience:</strong> <?= $coach['experience_years'] ?? 0 ?> ans</p>
                    <p><strong>Certifications:</strong><br><?= htmlspecialchars($coach['certifications'] ?? '---') ?></p>
                    <a class="btn" href="reserver.php?coach_id=<?= $coach['id'] ?>">Réserver une séance</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Aucun coach disponible pour le moment.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
