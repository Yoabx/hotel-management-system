<?php
$con = mysqli_connect("localhost", "root", "", "hotel");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$query = "CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($con, $query)) {
    echo "Table 'notifications' created successfully.";
} else {
    echo "Error creating table: " . mysqli_error($con);
}

mysqli_close($con);
?>
