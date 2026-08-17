<?php
$con = mysqli_connect("localhost", "root", "", "hotel");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$query = "ALTER TABLE roombook ADD COLUMN username VARCHAR(255) UNIQUE NOT NULL";

if (mysqli_query($con, $query)) {
    echo "Column 'username' added to 'roombook' table successfully.";
} else {
    echo "Error adding column: " . mysqli_error($con);
}

mysqli_close($con);
?>
