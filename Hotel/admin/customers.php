<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("location:index.php");
}
include('db.php');

if (isset($_POST['add_customer'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $roomType = $_POST['room_type'];
    $checkIn = $_POST['check_in'];
    $checkOut = $_POST['check_out'];
    $status = "Pending";

    $addCustomerQuery = "INSERT INTO reservations (name, email, phone, room_type, check_in, check_out, status) VALUES ('$name', '$email', '$phone', '$roomType', '$checkIn', '$checkOut', '$status')";
    mysqli_query($con, $addCustomerQuery);
    header("Location: status.php");
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Customer Reservation</title>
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
                            Customer Reservation <small>Fill in the details</small>
                        </h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Reservation Form
                            </div>
                            <div class="panel-body">
                                <form method="post" action="customers.php">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" name="name" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" name="email" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input type="text" name="phone" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Room Type</label>
                                        <select name="room_type" class="form-control" required>
                                            <option value="Single Room">Single Room</option>
                                            <option value="Double Room">Double Room</option>
                                            <option value="Master Bed Room">Master Bed Room</option>
                                            <option value="Triple Bed Room">Triple Bed Room</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Check-In Date</label>
                                        <input type="date" name="check_in" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Check-Out Date</label>
                                        <input type="date" name="check_out" class="form-control" required>
                                    </div>
                                    <button type="submit" name="add_customer" class="btn btn-primary">Add Reservation</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /. ROW  -->
            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>
    <!-- /. WRAPPER  -->
    <!-- JS Scripts-->
    <!-- jQuery Js -->
    <script src="assets/js/jquery-1.10.2.js"></script>
    <!-- Bootstrap Js -->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- Custom Js -->
    <script src="assets/js/custom-scripts.js"></script>
</body>
</html>
