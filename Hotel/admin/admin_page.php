<?php
include('db.php');
$sql = "SELECT * FROM reservations";
$result = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Page</title>
    <!-- Bootstrap Styles-->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FontAwesome Styles-->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- Custom Styles-->
    <link href="assets/css/custom-styles.css" rel="stylesheet" />
    <!-- Google Fonts-->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
</head>
<body>
    <div id="wrapper">
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-header">
                            Reservations
                        </h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Reservation List
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>First Name</th>
                                                <th>Last Name</th>
                                                <th>Username</th>
                                                <th>Phone</th>
                                                <th>Room Number</th>
                                                <th>Check In</th>
                                                <th>Check Out</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            while ($row = mysqli_fetch_array($result)) {
                                                $first_name = !empty($row['first_name']) ? $row['first_name'] : 'N/A';
                                                $last_name = !empty($row['last_name']) ? $row['last_name'] : 'N/A';
                                                $username = !empty($row['username']) ? $row['username'] : 'N/A';
                                                $phone = !empty($row['phone']) ? $row['phone'] : 'N/A';
                                                $room_number = !empty($row['room_number']) ? $row['room_number'] : 'N/A';
                                                $check_in = !empty($row['check_in']) ? $row['check_in'] : 'N/A';
                                                $check_out = !empty($row['check_out']) ? $row['check_out'] : 'N/A';
                                                echo "<tr>
                                                    <th>" . $row['id'] . "</th>
                                                    <th>" . $first_name . "</th>
                                                    <th>" . $last_name . "</th>
                                                    <th>" . $username . "</th>
                                                    <th>" . $phone . "</th>
                                                    <th>" . $room_number . "</th>
                                                    <th>" . $check_in . "</th>
                                                    <th>" . $check_out . "</th>
                                                    <th>" . $row['status'] . "</th>
                                                    <th>
                                                        <a href='home.php?confirm=" . $row['id'] . "' class='btn btn-success'>Confirm</a>
                                                        <a href='home.php?decline=" . $row['id'] . "' class='btn btn-danger'>Decline</a>
                                                        <a href='delete_reservation.php?id=" . $row['id'] . "' class='btn btn-warning'>Delete</a>
                                                        <a href='reservation_details.php?id=" . $row['id'] . "' class='btn btn-info'>View</a>
                                                    </th>
                                                </tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                    <?php
                                    if (mysqli_num_rows($result) == 0) {
                                        echo "<p>No reservations found.</p>";
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ...existing code... -->
            </div>
        </div>
    </div>
    <!-- JS Scripts-->
    <!-- jQuery Js -->
    <script src="assets/js/jquery-1.10.2.js"></script>
    <!-- Bootstrap Js -->
    <script src="assets/js/bootstrap.min.js"></script>
    <!-- Metis Menu Js -->
    <script src="assets/js/jquery.metisMenu.js"></script>
    <!-- Custom Js -->
    <script src="assets/js/custom-scripts.js"></script>
</body>
</html>
