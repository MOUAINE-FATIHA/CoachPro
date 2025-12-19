<?php
session_start();
require_once "connexion.php";
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !=='coach'){
    header("Location: log.php");
    exit();
}

$coach_id =$_SESSION['user_id'];
$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM bookings 
    WHERE coach_id = ? AND status = 'pending'
");
$stmt->bind_param("i", $coach_id);
$stmt->execute();
$pending = $stmt->get_result()->fetch_assoc()['total'];
$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM bookings b
    JOIN availabilities a ON a.id = b.availability_id
    WHERE b.coach_id = ? 
    AND b.status = 'accepted'
    AND a.date_avb = CURDATE()
");
$stmt->bind_param("i", $coach_id);
$stmt->execute();
$today = $stmt->get_result()->fetch_assoc()['total'];
$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM bookings b
    JOIN availabilities a ON a.id = b.availability_id
    WHERE b.coach_id = ? 
    AND b.status = 'accepted'
    AND a.date_avb = CURDATE() + INTERVAL 1 DAY
");
$stmt->bind_param("i", $coach_id);
$stmt->execute();
$tomorrow = $stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare("
    SELECT b.id, b.status,
           u.username AS athlete,
           a.date_avb, a.start_time, a.end_time
    FROM bookings b
    JOIN users u ON u.id = b.athlete_id
    JOIN availabilities a ON a.id = b.availability_id
    WHERE b.coach_id = ?
    ORDER BY a.date_avb ASC
");
$stmt->bind_param("i", $coach_id);
$stmt->execute();
$reservations = $stmt->get_result();
?>


<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Coach</title>

<style>
body {
    margin:0;
    font-family: Arial, sans-serif;
    background:#f4f6f8;
}
header {
    background:#203a43;
    color:white;
    padding:15px;
    text-align:center;
}
.container {
    max-width:1100px;
    margin:30px auto;
    padding:20px;
}
.stats {
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(200px,1fr));
    gap:20px;
}
.stat-box {
    background:white;
    padding:20px;
    border-radius:10px;
    text-align:center;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}
.stat-box h3 {
    margin:0;
    font-size:18px;
    color:#555;
}
.stat-box p {
    font-size:28px;
    margin:10px 0 0;
    color:#203a43;
    font-weight:bold;
}
table {
    width:100%;
    margin-top:30px;
    border-collapse: collapse;
    background:white;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}
th, td {
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:left;
}
th {
    background:#203a43;
    color:white;
}
button {
    padding:6px 10px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    color:white;
}
.accept { background:green; }
.reject { background:red; }
.status-pending { color:orange; font-weight:bold; }
.status-accepted { color:green; font-weight:bold; }
.status-rejected { color:red; font-weight:bold; }

@media(max-width:600px){
    table { font-size:14px; }
}
</style>
</head>

<body>

<header>
    <h2>Dashboard Coach</h2>
</header>

<div class="container">
    <div class="stats">
        <div class="stat-box">
            <h3>Demandes en attente</h3>
            <p><?= $pending ?></p>
        </div>
        <div class="stat-box">
            <h3>Séances aujourd'hui</h3>
            <p><?= $today ?></p>
        </div>
        <div class="stat-box">
            <h3>Séances demain</h3>
            <p><?= $tomorrow ?></p>
        </div>
    </div>
    <h3 style="margin-top:40px;">Les réservations</h3>
    <table>
        <tr>
            <th>Sportif</th>
            <th>Date</th>
            <th>Heure</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php while($r = $reservations->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($r['athlete']) ?></td>
            <td><?= $r['date_avb'] ?></td>
            <td><?= $r['start_time'] ?> - <?= $r['end_time'] ?></td>
            <td class="status-<?= $r['status'] ?>">
                <?= ucfirst($r['status']) ?>
            </td>
            <td>
                <?php if($r['status'] === 'pending'): ?>
                    <form method="POST" action="updateBooking.php" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $r['id'] ?>">
                        <input type="hidden" name="action" value="accepted">
                        <button class="accept">Accepter</button>
                    </form>
                    <form method="POST" action="updateBooking.php" style="display:inline;">
                        <input type="hidden" name="id" value="<?= $r['id'] ?>">
                        <input type="hidden" name="action" value="rejected">
                        <button class="reject">Refuser</button>
                    </form>
                <?php else: ?>
                    —
                <?php endif; ?>
            </td></tr>
        <?php endwhile; ?></table>
</div>

</body>
</html>
