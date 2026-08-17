<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("location:index.php");
}
include('db.php');

// Ensure the rooms table exists
$createRoomsTableQuery = "CREATE TABLE IF NOT EXISTS rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(50) NOT NULL,
    room_type VARCHAR(50) NOT NULL,
    floor INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'Available',
    image VARCHAR(255) DEFAULT NULL
)";
mysqli_query($con, $createRoomsTableQuery);

// Check if the 'floor' column exists, if not, add it
$checkColumnQuery = "SHOW COLUMNS FROM rooms LIKE 'floor'";
$columnResult = mysqli_query($con, $checkColumnQuery);
if (mysqli_num_rows($columnResult) == 0) {
    $alterTableQuery = "ALTER TABLE rooms ADD floor INT NOT NULL";
    mysqli_query($con, $alterTableQuery);
}

// Check if the 'price' column exists, if not, add it
$checkColumnQuery = "SHOW COLUMNS FROM rooms LIKE 'price'";
$columnResult = mysqli_query($con, $checkColumnQuery);
if (mysqli_num_rows($columnResult) == 0) {
    $alterTableQuery = "ALTER TABLE rooms ADD price DECIMAL(10, 2) NOT NULL";
    mysqli_query($con, $alterTableQuery);
}

// Check if the 'image' column exists, if not, add it
$checkColumnQuery = "SHOW COLUMNS FROM rooms LIKE 'image'";
$columnResult = mysqli_query($con, $checkColumnQuery);
if (mysqli_num_rows($columnResult) == 0) {
    $alterTableQuery = "ALTER TABLE rooms ADD image VARCHAR(255) DEFAULT NULL";
    mysqli_query($con, $alterTableQuery);
}

if (isset($_POST['add_room'])) {
    $roomNumber = $_POST['room_number'];
    $roomType = $_POST['room_type'];
    $floor = $_POST['floor'];
    $price = $_POST['price'];
    $image = $_FILES['room_image']['name'];
    $target = "uploads/" . basename($image);

    if (!empty($roomNumber) && !empty($roomType) && !empty($floor) && !empty($price) && !empty($image)) {
        if (move_uploaded_file($_FILES['room_image']['tmp_name'], $target)) {
            $addRoomQuery = "INSERT INTO rooms (room_number, room_type, floor, price, image) VALUES ('$roomNumber', '$roomType', '$floor', '$price', '$image')";
            mysqli_query($con, $addRoomQuery);
        }
    }
}

if (isset($_GET['delete_room'])) {
    $roomId = $_GET['delete_room'];
    $deleteRoomQuery = "DELETE FROM rooms WHERE id = $roomId";
    mysqli_query($con, $deleteRoomQuery);
    header("Location: control_panel.php");
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Control Panel</title>
    <!-- Bootstrap Styles-->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FontAwesome Styles-->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- Custom Styles-->
    <link href="assets/css/custom-styles.css" rel="stylesheet" />
</head>
<body>
    <div id="wrapper">
        <nav class="navbar navbar-default top-navbar" role="navigation">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="home.php"> <?php echo $_SESSION["user"]; ?> </a>
            </div>

            <ul class="nav navbar-top-links navbar-right">
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#" aria-expanded="false">
                        <i class="fa fa-user fa-fw"></i> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-user">
                        <li><a href="usersetting.php"><i class="fa fa-user fa-fw"></i> User Profile</a>
                        </li>
                        <li><a href="settings.php"><i class="fa fa-gear fa-fw"></i> Settings</a>
                        </li>
                        <li class="divider"></li>
                        <li><a href="logout.php"><i class="fa fa-sign-out fa-fw"></i> Logout</a>
                        </li>
                    </ul>
                    <!-- /.dropdown-user -->
                </li>
                <!-- /.dropdown -->
            </ul>
        </nav>
        <!--/. NAV TOP  -->
        <nav class="navbar-default navbar-side" role="navigation">
            <div class="sidebar-collapse">
                <ul class="nav" id="main-menu">
                    <li>
                        <a href="home.php"><i class="fa fa-dashboard"></i> Status</a>
                    </li>
                    <li>
                        <a href="messages.php"><i class="fa fa-desktop"></i> News Letters</a>
                    </li>
                    <li>
                        <a href="roombook.php"><i class="fa fa-bar-chart-o"></i> Room Booking</a>
                    </li>
                    <li>
                        <a href="payment.php"><i class="fa fa-qrcode"></i> Payment</a>
                    </li>
                    <li>
                        <a href="profit.php"><i class="fa fa-qrcode"></i> Profit</a>
                    </li>
                    <li>
                        <a href="admin_page.php"><i class="fa fa-table"></i> Reservations</a>
                    </li>
                    <li>
                        <a href="control_panel.php" class="active-menu"><i class="fa fa-cogs"></i> Control Panel</a>
                    </li>
                    <li>
                        <a href="customers.php"><i class="fa fa-users"></i> Customers</a>
                    </li>
                    <li>
                        <a href="logout.php"><i class="fa fa-sign-out fa-fw"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </nav>
        <!-- /. NAV SIDE  -->
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-header">
                            Control Panel <small>Manage Rooms and Bookings</small>
                        </h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <button class="btn btn-primary" data-toggle="modal" data-target="#addRoomModal">Add a Room</button>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Room List
                            </div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Room Number</th>
                                                <th>Condition</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $roomQuery = "SELECT * FROM rooms";
                                            $roomResult = mysqli_query($con, $roomQuery);
                                            while ($roomRow = mysqli_fetch_array($roomResult)) {
                                                $roomId = $roomRow['id'];
                                                $roomNumber = $roomRow['room_number'];
                                                $roomStatus = $roomRow['status'];
                                                echo "<tr>
                                                    <td>$roomNumber</td>
                                                    <td>";
                                                if ($roomStatus == 'Available') {
                                                    echo "<a href='book_room.php?room_id=$roomId' class='btn btn-success'>Book Now</a>";
                                                } else {
                                                    echo "<span class='btn btn-danger'>Booked</span>";
                                                }
                                                echo "</td>
                                                    <td>
                                                        <a href='edit_room.php?room_id=$roomId' class='btn btn-info'>Edit</a>
                                                        <a href='control_panel.php?delete_room=$roomId' class='btn btn-danger'>Delete</a>
                                                    </td>
                                                </tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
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
    <!-- Add Room Modal -->
    <div class="modal fade" id="addRoomModal" tabindex="-1" role="dialog" aria-labelledby="addRoomModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" id="addRoomModalLabel">Add a Room</h4>
                </div>
                <form method="post" action="control_panel.php" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Room Number</label>
                            <input type="text" name="room_number" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Room Type</label>
                            <select name="room_type" class="form-control" required>
                                <option value="Single Room">Single bed  Room</option>
                                <option value="Double Room">Double bed  Room</option>
                                <option value="Master Bed Room">Master Bed Room</option>
                                <option value="Triple Bed Room">Triple Bed Room</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Floor</label>
                            <input type="number" name="floor" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Price</label>
                            <input type="number" step="0.01" name="price" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Room Image</label>
                            <input type="file" name="room_image" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" name="add_room" class="btn btn-primary">Add Room</button>
                    </div>
                </form>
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
