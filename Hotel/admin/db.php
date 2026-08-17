<?php
$con = mysqli_connect("localhost", "root", "", "hotel");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$checkColumnQuery = "SHOW COLUMNS FROM `roombook` LIKE 'payment_screenshot'";
$result = mysqli_query($con, $checkColumnQuery);
if (mysqli_num_rows($result) == 0) {
    $alterTableQuery = "ALTER TABLE `roombook` ADD `payment_screenshot` VARCHAR(255) NOT NULL";
    mysqli_query($con, $alterTableQuery);
}
?>