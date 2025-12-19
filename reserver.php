<?php
session_start();
require_once "connexion.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'sportif') {
    header("Location: login.php");
    exit;
}
if (!isset($_GET['coach_id'])) {
    header("Location: dash-sportif.php");
    exit;
}

$coach_id = intval($_GET['coach_id']);
$success = "";
$error = "";

$stmtCoach = $conn->prepare("
    SELECT u.username, 
           c.description, c.experience_years, c.certifications, c.photo
    FROM users u
    LEFT JOIN coach_profiles c ON u.id = c.user_id
    WHERE u.id=? AND u.role='coach'
");
$stmtCoach->bind_param("i", $coach_id);
$stmtCoach->execute();
$coachResult = $stmtCoach->get_result();

if ($coachResult->num_rows !== 1) {
    $error = "Coach introuvable";
} else {
    $coach = $coachResult->fetch_assoc();
}
$stmt = $conn->prepare("SELECT * FROM availabilities WHERE coach_id=? AND status='available' ORDER BY date_avb, start_time");
$stmt->bind_param("i", $coach_id);
$stmt->execute();
$availResult = $stmt->get_result();
$availabilities = [];
while ($row = $availResult->fetch_assoc()) {
    $availabilities[] = $row;
}
if (isset($_POST['reserver'])) {
    $athlete_id = $_SESSION['user_id'];
    $availability_id = intval($_POST['availability_id']);

    $stmtInsert = $conn->prepare("INSERT INTO bookings (athlete_id, coach_id, availability_id, status) VALUES (?, ?, ?, 'pending')");
    $stmtInsert->bind_param("iii", $athlete_id, $coach_id, $availability_id);

    if ($stmtInsert->execute()) {
        $stmtUpdate = $conn->prepare("UPDATE availabilities SET status='booked' WHERE id=?");
        $stmtUpdate->bind_param("i", $availability_id);
        $stmtUpdate->execute();

        $success = "Réservation réussie !";
        header("Refresh:1");
    } else {
        $error = "Erreur lors de la réservation. Essayez encore.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Réserver une séance</title>

<style>
* { box-sizing: border-box; font-family: Arial, sans-serif; }
body { margin:0; min-height:100vh; background:#f4f6f8; }

.navbar { background:#203a43; color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center; }
.navbar h2 { margin:0; }
.navbar a { color:white; text-decoration:none; font-weight:bold; }

.container { padding:20px; max-width:600px; margin:auto; }
.container h3 { margin-bottom:20px; color:#203a43; }

.coach-info { background:#fff; padding:15px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); margin-bottom:20px; text-align:center; }
.coach-info img { width:100px; height:100px; border-radius:50%; object-fit:cover; margin-bottom:10px; }

form { background:#fff; padding:15px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
select, button { width:100%; padding:12px; margin:8px 0; border-radius:5px; border:1px solid #ccc; }
button { background:#203a43; color:white; border:none; font-size:16px; cursor:pointer; }
button:hover { background:#0f2027; }

.message { text-align:center; margin-bottom:10px; font-size:14px; }
.success { color:green; }
.error { color:red; }

@media (max-width:480px) { .container { margin:20px; padding:15px; } }
</style>
</head>

<body>

<div class="navbar">
    <h2>Réserver une séance</h2>
    <a href="dashboard_sportif.php">Retour</a>
</div>

<div class="container">

<?php if ($error): ?>
    <div class="message error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="message success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if (isset($coach)): ?>
<div class="coach-info">
    <img src="<?= $coach['photo'] ? $coach['photo'] : 'default.png' ?>" alt="Coach">
    <h4><?= htmlspecialchars($coach['username']) ?></h4>
    <p><?= htmlspecialchars($coach['description'] ?? 'Aucune description') ?></p>
    <p><strong>Expérience:</strong> <?= $coach['experience_years'] ?? 0 ?> ans</p>
    <p><strong>Certifications:</strong><br><?= htmlspecialchars($coach['certifications'] ?? '---') ?></p>
</div>

<?php if (count($availabilities) > 0): ?>
<form method="POST">
    <label for="availability_id">Choisir un créneau disponible :</label>
    <select name="availability_id" required>
        <?php foreach ($availabilities as $a): ?>
            <option value="<?= $a['id'] ?>">
                <?= $a['date_avb'] ?> de <?= $a['start_time'] ?> à <?= $a['end_time'] ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit" name="reserver">Confirmer réservation</button>
</form>
<?php else: ?>
<p>Aucun créneau disponible pour ce coach pour le moment.</p>
<?php endif; ?>

<?php endif; ?>
</div>

</body>
</html>
