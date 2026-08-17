<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("location:index.php");
}
include('db.php');

if (isset($_GET['room_id'])) {
    $roomId = $_GET['room_id'];
    $roomQuery = "SELECT * FROM rooms WHERE id = $roomId";
    $roomResult = mysqli_query($con, $roomQuery);
    $roomRow = mysqli_fetch_array($roomResult);
}

if (isset($_POST['edit_room'])) {
    $roomId = $_POST['room_id'];
    $roomNumber = $_POST['room_number'];
    $roomType = $_POST['room_type'];
    $floor = $_POST['floor'];
    $price = $_POST['price'];
    $image = $_FILES['room_image']['name'];
    $target = "uploads/" . basename($image);

    if (!empty($roomNumber) && !empty($roomType) && !empty($floor) && !empty($price)) {
        if ($image) {
            move_uploaded_file($_FILES['room_image']['tmp_name'], $target);
            $updateRoomQuery = "UPDATE rooms SET room_number = '$roomNumber', room_type = '$roomType', floor = '$floor', price = '$price', image = '$image' WHERE id = $roomId";
        } else {
            $updateRoomQuery = "UPDATE rooms SET room_number = '$roomNumber', room_type = '$roomType', floor = '$floor', price = '$price' WHERE id = $roomId";
        }
        mysqli_query($con, $updateRoomQuery);
        header("Location: control_panel.php");
    }
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Room</title>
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
                            Edit Room <small>Update Room Details</small>
                        </h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                Room Details
                            </div>
                            <div class="panel-body">
                                <form method="post" action="edit_room.php" enctype="multipart/form-data">
                                    <input type="hidden" name="room_id" value="<?php echo $roomRow['id']; ?>">
                                    <div class="form-group">
                                        <label>Room Number</label>
                                        <input type="text" name="room_number" class="form-control" value="<?php echo $roomRow['room_number']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Room Type</label>
                                        <select name="room_type" class="form-control" required>
                                            <option value="Single Room" <?php if ($roomRow['room_type'] == 'Single Room') echo 'selected'; ?>>Single bed Room</option>
                                            <option value="Double Room" <?php if ($roomRow['room_type'] == 'Double Room') echo 'selected'; ?>>Double bed Room</option>
                                            <option value="Master Bed Room" <?php if ($roomRow['room_type'] == 'Master Bed Room') echo 'selected'; ?>>Master Bed Room</option>
                                            <option value="Triple Bed Room" <?php if ($roomRow['room_type'] == 'Triple Bed Room') echo 'selected'; ?>>Triple Bed Room</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Floor</label>
                                        <input type="number" name="floor" class="form-control" value="<?php echo $roomRow['floor']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Price</label>
                                        <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $roomRow['price']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Room Image</label>
                                        <input type="file" name="room_image" class="form-control">
                                        <img src="uploads/<?php echo $roomRow['image']; ?>" alt="Room Image" style="width: 300px; height: 300px;">
                                    </div>
                                    <button type="submit" name="edit_room" class="btn btn-primary">Update Room</button>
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
