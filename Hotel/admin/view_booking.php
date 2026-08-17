<?php
session_start();
if(!isset($_SESSION["user"]))
{
 header("location:index.php");
}
include ('db.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM roombook WHERE id='$id'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
} else {
    header("location:home.php");
}

// Confirm booking
if (isset($_GET['confirm'])) {
    $id = $_GET['confirm'];
    $updateQuery = "UPDATE roombook SET stat='Conform' WHERE id='$id'";
    if (mysqli_query($con, $updateQuery)) {
        // Send notification to user
        $userQuery = "SELECT user_id FROM roombook WHERE id='$id'";
        $userResult = mysqli_query($con, $userQuery);
        if ($userRow = mysqli_fetch_assoc($userResult)) {
            $userId = $userRow['user_id'];
            $notificationQuery = "INSERT INTO notifications (user_id, message) VALUES ('$userId', 'Your booking has been confirmed.')";
            mysqli_query($con, $notificationQuery);
        }
        header("location:home.php");
    }
}

// Decline booking
if (isset($_GET['decline'])) {
    $id = $_GET['decline'];
    $deleteQuery = "DELETE FROM roombook WHERE id='$id'";
    mysqli_query($con, $deleteQuery);
    header("location:home.php");
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>View Booking</title>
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
                            Booking Details <small>Full Information</small>
                        </h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Personal Information
                            </div>
                            <div class="panel-body">
                                <p><strong>Title:</strong> <?php echo $row['Title']; ?></p>
                                <p><strong>First Name:</strong> <?php echo $row['FName']; ?></p>
                                <p><strong>Last Name:</strong> <?php echo $row['LName']; ?></p>
                                <p><strong>Username:</strong> <?php echo $row['username']; ?></p>
                                <p><strong>Nationality:</strong> <?php echo $row['National']; ?></p>
                                <p><strong>Country:</strong> <?php echo $row['Country']; ?></p>
                                <p><strong>Phone:</strong> <?php echo $row['Phone']; ?></p>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Booking Information
                            </div>
                            <div class="panel-body">
                                <p><strong>Type Of Room:</strong> <?php echo $row['TRoom']; ?></p>
                                <p><strong>Bedding Type:</strong> <?php echo $row['Bed']; ?></p>
                                <p><strong>No. of Rooms:</strong> <?php echo $row['NRoom']; ?></p>
                                <p><strong>Meal Plan:</strong> <?php echo $row['Meal']; ?></p>
                                <p><strong>Check-In:</strong> <?php echo $row['cin']; ?></p>
                                <p><strong>Check-Out:</strong> <?php echo $row['cout']; ?></p>
                                <p><strong>Status:</strong> <?php echo $row['stat']; ?></p>
                                <p><strong>No. of Days:</strong> <?php echo $row['nodays']; ?></p>
                                <p><strong>Payment Screenshot:</strong> <a href="/burqito/Hotel/admin/<?php echo $row['payment_screenshot']; ?>" target="_blank">View Screenshot</a></p>
                            </div>
                        </div>
                        <a href="home.php" class="btn btn-primary">Back to Status</a>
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
    <!-- Metis Menu Js -->
    <script src="assets/js/jquery.metisMenu.js"></script>
    <!-- Custom Js -->
    <script src="assets/js/custom-scripts.js"></script>
</body>
</html>