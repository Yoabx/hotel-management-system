<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("location:index.php");
    exit();
}

$username = $_SESSION['user'];
$query = $con->prepare("SELECT message, created_at FROM notifications WHERE username = ? ORDER BY created_at DESC");
$query->bind_param("s", $username);
$query->execute();
$result = $query->get_result();

echo "<h2>Your Notifications</h2>";
while ($row = $result->fetch_assoc()) {
    echo "<div class='notification'>";
    echo "<p><strong>" . htmlspecialchars($row['created_at']) . "</strong></p>";
    echo "<p>" . htmlspecialchars($row['message']) . "</p>";
    echo "</div>";
}
?>
