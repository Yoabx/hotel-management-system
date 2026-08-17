<?php
include('db.php');

$sql = "CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(255) NOT NULL,
    room_number VARCHAR(10) NOT NULL,
    payment_screenshot VARCHAR(255) NOT NULL,
    id_image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($con, $sql)) {
    echo "Table 'reservations' created successfully!";
} else {
    echo "Error creating table: " . mysqli_error($con);
}
?>
