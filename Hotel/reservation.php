<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $room_number = $_POST['room_number'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $payment_screenshot = $_POST['payment_screenshot'];
    $passport_id_image = $_POST['passport_id_image'];

    $query = "INSERT INTO reservations (first_name, last_name, username, email, phone, room_number, check_in, check_out, payment_screenshot, passport_id_image) 
              VALUES ('$first_name', '$last_name', '$username', '$email', '$phone', '$room_number', '$check_in', '$check_out', '$payment_screenshot', '$passport_id_image')";
    
    if (mysqli_query($con, $query)) {
        echo "Reservation successfully created.";
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/custom-styles.css" rel="stylesheet" />
</head>
<body>
    <div class="container">
        <form method="POST" action="reservation.php">
            <div class="form-group">
                <label for="first_name">First Name</label>
                <input type="text" class="form-control" id="first_name" name="first_name" required>
            </div>
            <div class="form-group">
                <label for="last_name">Last Name</label>
                <input type="text" class="form-control" id="last_name" name="last_name" required>
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" required>
            </div>
            <div class="form-group">
                <label for="room_number">Room Number</label>
                <input type="number" class="form-control" id="room_number" name="room_number" required>
            </div>
            <div class="form-group">
                <label for="check_in">Check In</label>
                <input type="date" class="form-control" id="check_in" name="check_in" required>
            </div>
            <div class="form-group">
                <label for="check_out">Check Out</label>
                <input type="date" class="form-control" id="check_out" name="check_out" required>
            </div>
            <div class="form-group">
                <label for="payment_screenshot">Payment Screenshot</label>
                <input type="text" class="form-control" id="payment_screenshot" name="payment_screenshot" required>
            </div>
            <div class="form-group">
                <label for="passport_id_image">National ID or Passport Image</label>
                <input type="text" class="form-control" id="passport_id_image" name="passport_id_image" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
    <script src="assets/js/jquery-1.10.2.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/custom-scripts.js"></script>
</body>
</html>
