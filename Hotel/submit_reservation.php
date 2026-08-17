<?php
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $username = $_POST['username'];
    $phone = $_POST['phone'];
    $room_number = $_POST['room_number'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $payment_screenshot = $_POST['payment_screenshot'];
    $passport_id_image = $_POST['passport_id_image']; // Add this line

    $sql = "INSERT INTO reservations (first_name, last_name, username, phone, room_number, check_in, check_out, status, payment_screenshot, passport_id_image) 
            VALUES ('$first_name', '$last_name', '$username', '$phone', '$room_number', '$check_in', '$check_out', 'Not Confirmed', '$payment_screenshot', '$passport_id_image')"; // Modify this line

    if (mysqli_query($con, $sql)) {
        echo "Reservation submitted successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($con);
    }

    mysqli_close($con);
}
?>
