<?php
session_start();
require_once "connexion.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: log.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "
    SELECT b.id as booking_id, b.status, b.created_at, a.username as coach_name, c.date_avb, c.start_time, c.end_time
    FROM bookings b
    JOIN users a ON a.id = b.coach_id
    JOIN availabilities c ON c.id = b.availability_id
    WHERE b.athlete_id = ?
    ORDER BY c.date_avb DESC, c.start_time DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mes Réservations</title>
<style>
body { font-family: Arial, sans-serif; background: #f2f2f2; margin:0; padding:0; }
.container { max-width:900px; margin:50px auto; padding:20px; background:#fff; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
h2 { text-align:center; color:#203a43; margin-bottom:20px; }
table { width:100%; border-collapse: collapse; }
th, td { padding:12px; text-align:left; border-bottom:1px solid #ddd; }
th { background:#203a43; color:white; }
.status-pending { color: orange; font-weight:bold; }
.status-accepted { color: green; font-weight:bold; }
.status-rejected { color: red; font-weight:bold; }
.status-canceled { color: gray; font-weight:bold; }
button.cancel-btn { padding:6px 12px; background:red; color:white; border:none; border-radius:5px; cursor:pointer; }
button.cancel-btn:hover { background:#900; }
@media (max-width:600px) { table, th, td { font-size:14px; } }
</style>
</head>
<body>

<div class="container">
    <h2>Mes Réservations</h2>
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Coach</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['coach_name']) ?></td>
                <td><?= $row['date_avb'] ?></td>
                <td><?= $row['start_time'] ?> - <?= $row['end_time'] ?></td>
                <td class="status-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></td>
                <td>
                    <?php if($row['status'] == 'pending' || $row['status'] == 'accepted'): ?>
                        <form method="POST" action="annulerReservation.php" style="display:inline;">
                            <input type="hidden" name="booking_id" value="<?= $row['booking_id'] ?>">
                            <button type="submit" class="cancel-btn">Annuler</button>
                        </form>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Aucune réservation pour le moment.</p>
    <?php endif; ?>
</div>

</body>
</html>
