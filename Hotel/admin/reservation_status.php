<?php
include('db.php');

// Fetch all reservation details
$sql = "SELECT name, phone, email, room_number, check_in, check_out, status, payment_screenshot, id_image, created_at FROM reservations ORDER BY created_at DESC";
$result = mysqli_query($con, $sql);
$reservations = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Reservation Status</title>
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
                        <h1 class="page-header">Reservation Status</h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                Reservation Requests
                            </div>
                            <div class="panel-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>Room Number</th>
                                            <th>Check In</th>
                                            <th>Check Out</th>
                                            <th>Status</th>
                                            <th>Payment Screenshot</th>
                                            <th>ID Image</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($reservations as $reservation): ?>
                                            <tr>
                                                <td><?php echo !empty($reservation['name']) ? $reservation['name'] : 'N/A'; ?></td>
                                                <td><?php echo !empty($reservation['phone']) ? $reservation['phone'] : 'N/A'; ?></td>
                                                <td><?php echo !empty($reservation['email']) ? $reservation['email'] : 'N/A'; ?></td>
                                                <td><?php echo !empty($reservation['room_number']) ? $reservation['room_number'] : 'N/A'; ?></td>
                                                <td><?php echo !empty($reservation['check_in']) ? $reservation['check_in'] : 'N/A'; ?></td>
                                                <td><?php echo !empty($reservation['check_out']) ? $reservation['check_out'] : 'N/A'; ?></td>
                                                <td><?php echo !empty($reservation['status']) ? $reservation['status'] : 'N/A'; ?></td>
                                                <td><img src="<?php echo !empty($reservation['payment_screenshot']) ? $reservation['payment_screenshot'] : 'N/A'; ?>" alt="Payment Screenshot" style="max-width: 100px;"></td>
                                                <td><img src="<?php echo !empty($reservation['id_image']) ? $reservation['id_image'] : 'N/A'; ?>" alt="ID Image" style="max-width: 100px;"></td>
                                                <td><?php echo !empty($reservation['created_at']) ? $reservation['created_at'] : 'N/A'; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- JS Scripts-->
    <script src="assets/js/jquery-1.10.2.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/jquery.metisMenu.js"></script>
    <script src="assets/js/custom-scripts.js"></script>
</body>
</html>
