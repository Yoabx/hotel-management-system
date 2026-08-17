<?php
include('db.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM reservations WHERE id = $id";
    if (mysqli_query($con, $sql)) {
        header("Location: admin_page.php");
    } else {
        echo "Error deleting record: " . mysqli_error($con);
    }
} else {
    header("Location: admin_page.php");
}
?>
