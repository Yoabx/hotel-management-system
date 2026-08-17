<?php
include('db.php');

$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = isset($_POST['first_name']) ? $_POST['first_name'] : '';
    $last_name = isset($_POST['last_name']) ? $_POST['last_name'] : '';
    $username = isset($_POST['username']) ? $_POST['username'] : '';
    $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $room_number = isset($_POST['room_number']) ? $_POST['room_number'] : '';
    $check_in = isset($_POST['check_in']) ? $_POST['check_in'] : '';
    $check_out = isset($_POST['check_out']) ? $_POST['check_out'] : '';
    $status = isset($_POST['status']) ? $_POST['status'] : 'Not Confirmed';
    $payment_screenshot = isset($_FILES['payment_screenshot']) ? $_FILES['payment_screenshot'] : null;
    $passport_id_image = isset($_FILES['passport_id_image']) ? $_FILES['passport_id_image'] : null;

    // Handle file uploads
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $payment_screenshot_path = '';
    $passport_id_image_path = '';

    if (isset($_FILES['payment_screenshot']) && $_FILES['payment_screenshot']['error'] == 0) {
        $payment_screenshot_path = $target_dir . basename($_FILES['payment_screenshot']['name']);
        move_uploaded_file($_FILES['payment_screenshot']['tmp_name'], $payment_screenshot_path);
    }

    if (isset($_FILES['passport_id_image']) && $_FILES['passport_id_image']['error'] == 0) {
        $passport_id_image_path = $target_dir . basename($_FILES['passport_id_image']['name']);
        move_uploaded_file($_FILES['passport_id_image']['tmp_name'], $passport_id_image_path);
    }

    // Insert reservation details into the database
    $sql = "INSERT INTO reservations (first_name, last_name, username, email, phone, room_number, check_in, check_out, status, payment_screenshot, passport_id_image) VALUES ('$first_name', '$last_name', '$username', '$email', '$phone', '$room_number', '$check_in', '$check_out', '$status', '$payment_screenshot_path', '$passport_id_image_path')";
    if (mysqli_query($con, $sql)) {
        $response['status'] = 'success';
        $response['message'] = 'Reservation request sent successfully!';
    } else {
        $response['status'] = 'error';
        $response['message'] = 'Error: ' . mysqli_error($con);
    }
}

echo json_encode($response);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Status</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/custom-styles.css" rel="stylesheet" />
</head>
<body>
    <div class="container">
        <div class="card mt-5">
            <div class="card-body">
                <h5 class="card-title"><?php echo $response['status']; ?></h5>
                <p class="card-text"><?php echo $response['message']; ?></p>
                <a href="/burqito/Hotel/index.php" class="btn btn-primary">Go Back</a>
            </div>
        </div>
    </div>
    <script src="assets/js/jquery-1.10.2.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
</body>
</html>
