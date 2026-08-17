<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("location:index.php");
}
include('db.php');

if (isset($_POST['book'])) {
    $roomId = $_POST['room_id'];
    $customerName = $_POST['customer_name'];
    $customerEmail = $_POST['customer_email'];
    $checkIn = $_POST['check_in'];
    $checkOut = $_POST['check_out'];

    $bookQuery = "INSERT INTO roombook (room_id, FName, Email, cin, cout, stat) VALUES ('$roomId', '$customerName', '$customerEmail', '$checkIn', '$checkOut', 'Conform')";
    if (mysqli_query($con, $bookQuery)) {
        $updateRoomQuery = "UPDATE rooms SET status='Booked' WHERE id='$roomId'";
        mysqli_query($con, $updateRoomQuery);
        echo "<script type='text/javascript'> alert('Room booked successfully')</script>";
    } else {
        echo "<script type='text/javascript'> alert('Error booking room')</script>";
    }
}

if (isset($_GET['room_id'])) {
    $roomId = $_GET['room_id'];
    $roomQuery = "SELECT * FROM rooms WHERE id='$roomId'";
    $roomResult = mysqli_query($con, $roomQuery);
    $roomRow = mysqli_fetch_array($roomResult);
    $roomNumber = $roomRow['room_number'];
    $roomType = $roomRow['room_type'];
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Book Room</title>
    <!-- Bootstrap Styles-->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FontAwesome Styles-->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- Custom Styles-->
    <link href="assets/css/custom-styles.css" rel="stylesheet" />
</head>
<body>
    <div id="wrapper">
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-header">
                            Book Room <small>Room Number: <?php echo $roomNumber; ?>, Room Type: <?php echo $roomType; ?></small>
                        </h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <form method="post" action="book_room.php">
                            <input type="hidden" name="room_id" value="<?php echo $roomId; ?>">
                            <div class="form-group">
                                <label>Customer Name</label>
                                <input type="text" name="customer_name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Customer Email</label>
                                <input type="email" name="customer_email" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Check In</label>
                                <input type="date" name="check_in" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Check Out</label>
                                <input type="date" name="check_out" class="form-control" required>
                            </div>
                            <button type="submit" name="book" class="btn btn-primary">Book Room</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- JS Scripts-->
    <!-- jQuery Js -->
    <script src="assets/js/jquery-1.10.2.js"></script>
    <!-- Bootstrap Js -->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- Custom Js -->
    <script src="assets/js/custom-scripts.js"></script>
</body>
</html>
