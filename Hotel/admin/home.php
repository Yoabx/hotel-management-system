<?php  
session_start();  
if (!isset($_SESSION["user"])) {
    header("location:index.php");
}
include ('db.php');

// Check database connection
if ($con->connect_error) {
    error_log("Database connection failed: " . $con->connect_error);
    die("Database connection failed: " . $con->connect_error);
}

// Confirm booking
if (isset($_POST['confirm'])) {
    $id = $_POST['confirm'];
    $adminMessage = isset($_POST['admin_message']) ? $_POST['admin_message'] : '';

    // Validate ID
    if (empty($id) || !is_numeric($id)) { // Ensure ID is numeric
        error_log("Invalid ID received for confirmation: " . var_export($id, true)); // Debugging log
        echo json_encode(['success' => false, 'message' => 'Invalid reservation ID']);
        exit;
    }

    // Log the reservation ID being checked
    error_log("Checking reservation ID: " . $id);

    // Check if reservation exists first
    $checkQuery = $con->prepare("SELECT * FROM reservations WHERE id = ?");
    if (!$checkQuery) {
        error_log("Prepare failed: (" . $con->errno . ") " . $con->error);
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit;
    }
    $checkQuery->bind_param("i", $id);
    if (!$checkQuery->execute()) {
        error_log("Execute failed: (" . $checkQuery->errno . ") " . $checkQuery->error);
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit;
    }
    $checkResult = $checkQuery->get_result();
    if ($checkResult->num_rows === 0) {
        error_log("Reservation not found for ID: " . $id); // Log the error
        echo json_encode(['success' => false, 'message' => 'Reservation not found']);
        exit;
    }
    $reservation = $checkResult->fetch_assoc();

    // Proceed with confirmation
    $updateQuery = $con->prepare("UPDATE reservations SET status='Confirmed', admin_message=? WHERE id=?");
    $updateQuery->bind_param("si", $adminMessage, $id);
    if ($updateQuery->execute()) {
        // Create notifications table if not exists
        $createTableQuery = "CREATE TABLE IF NOT EXISTS notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        mysqli_query($con, $createTableQuery);

        // Send notification
        $notificationMessage = "Your booking has been confirmed. " . $adminMessage;
        $notificationQuery = $con->prepare("INSERT INTO notifications (username, message) VALUES (?, ?)");
        $notificationQuery->bind_param("ss", $reservation['username'], $notificationMessage);
        $notificationQuery->execute();

        // Update room status
        $updateRoomQuery = $con->prepare("UPDATE rooms SET status='Booked' WHERE id=?");
        $updateRoomQuery->bind_param("i", $reservation['room_number']);
        $updateRoomQuery->execute();

        echo json_encode(['success' => true, 'id' => $id, 'status' => 'Confirmed', 'message' => 'Booking confirmed successfully']);
        exit;
    } else {
        echo json_encode(['success' => false, 'message' => 'Error confirming booking']);
        exit;
    }
}

// Decline booking
if (isset($_POST['decline'])) {
    $id = $_POST['decline'];
    $adminMessage = isset($_POST['admin_message']) ? $_POST['admin_message'] : '';

    // Validate ID
    if (empty($id) || !is_numeric($id)) { // Ensure ID is numeric
        error_log("Invalid ID received for decline: " . var_export($id, true)); // Debugging log
        echo json_encode(['success' => false, 'message' => 'Invalid reservation ID']);
        exit;
    }

    // Log the reservation ID being checked
    error_log("Checking reservation ID: " . $id);

    // Check if reservation exists first
    $checkQuery = $con->prepare("SELECT * FROM reservations WHERE id = ?");
    if (!$checkQuery) {
        error_log("Prepare failed: (" . $con->errno . ") " . $con->error);
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit;
    }
    $checkQuery->bind_param("i", $id);
    if (!$checkQuery->execute()) {
        error_log("Execute failed: (" . $checkQuery->errno . ") " . $checkQuery->error);
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit;
    }
    $checkResult = $checkQuery->get_result();
    if ($checkResult->num_rows === 0) {
        error_log("Reservation not found for ID: " . $id); // Log the error
        echo json_encode(['success' => false, 'message' => 'Reservation not found']);
        exit;
    }
    $reservation = $checkResult->fetch_assoc();

    // Proceed with decline
    $updateQuery = $con->prepare("UPDATE reservations SET status='Declined', admin_message=? WHERE id=?");
    $updateQuery->bind_param("si", $adminMessage, $id);
    if ($updateQuery->execute()) {
        // Send notification
        $notificationMessage = "Your booking has been declined. " . $adminMessage;
        $notificationQuery = $con->prepare("INSERT INTO notifications (username, message) VALUES (?, ?)");
        $notificationQuery->bind_param("ss", $reservation['username'], $notificationMessage);
        $notificationQuery->execute();

        echo json_encode(['success' => true, 'id' => $id, 'status' => 'Declined', 'message' => 'Booking declined successfully']);
        exit;
    } else {
        echo json_encode(['success' => false, 'message' => 'Error declining booking']);
        exit;
    }
}

// Delete booking
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $deleteQuery = $con->prepare("DELETE FROM reservations WHERE id=?");
    $deleteQuery->bind_param("i", $id);
    if ($deleteQuery->execute()) {
        echo "<script type='text/javascript'> alert('Booking deleted successfully')</script>";
    } else {
        echo "<script type='text/javascript'> alert('Error deleting booking')</script>";
    }
}

// Display booking requests
$sql = "SELECT id, first_name, last_name, username, phone, room_number, check_in, check_out, status, payment_screenshot, passport_id_image FROM reservations";
$re = mysqli_query($con, $sql);
if (!$re) {
    error_log("Error fetching reservations: " . mysqli_error($con));
    die("Error fetching reservations: " . mysqli_error($con));
}
$c = mysqli_num_rows($re);
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Administrator</title>
    <!-- Bootstrap Styles-->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FontAwesome Styles-->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- Morris Chart Styles-->
    <link href="assets/js/morris/morris-0.4.3.min.css" rel="stylesheet" />
    <!-- Custom Styles-->
    <link href="assets/css/custom-styles.css" rel="stylesheet" />
    <!-- Google Fonts-->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                        <li><a href="usersetting.php"><i class="fa fa-user fa-fw"></i> User Profile</a></li>
                        <li><a href="settings.php"><i class="fa fa-gear fa-fw"></i> Settings</a></li>
                        <li class="divider"></li>
                        <li><a href="logout.php"><i class="fa fa-sign-out fa-fw"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </nav>
        <nav class="navbar-default navbar-side" role="navigation">
            <div class="sidebar-collapse">
                <ul class="nav" id="main-menu">
                    <li><a class="active-menu" href="home.php"><i class="fa fa-dashboard"></i> Status</a></li>
                    <li><a href="messages.php"><i class="fa fa-desktop"></i> News Letters</a></li>
                    <li><a href="roombook.php"><i class="fa fa-bar-chart-o"></i> Room Booking</a></li>
                    <li><a href="payment.php"><i class="fa fa-qrcode"></i> Payment</a></li>
                    <li><a href="profit.php"><i class="fa fa-qrcode"></i> Profit</a></li>
                    <li><a href="admin_page.php"><i class="fa fa-table"></i> Reservations</a></li>
                    <li><a href="control_panel.php"><i class="fa fa-cogs"></i> Control Panel</a></li>
                    <li><a href="logout.php"><i class="fa fa-sign-out fa-fw"></i> Logout</a></li>
                </ul>
            </div>
        </nav>
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-header">Status <small>Room Booking</small></h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">New Room Bookings</div>
                            <div class="panel-body">
                                <div class="panel-group" id="accordion">
                                    <div class="panel panel-primary">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">
                                                    <button class="btn btn-default" type="button">
                                                        New Room Bookings <span class="badge"><?php echo $c; ?></span>
                                                    </button>
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="collapseTwo" class="panel-collapse in" style="height: auto;">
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
                                                            while ($trow = mysqli_fetch_array($re)) {
                                                                echo "<tr>
                                                                    <th>" . htmlspecialchars($trow['id']) . "</th>
                                                                    <th>" . htmlspecialchars($trow['first_name']) . "</th>
                                                                    <th>" . htmlspecialchars($trow['last_name']) . "</th>
                                                                    <th>" . htmlspecialchars($trow['username']) . "</th>
                                                                    <th>" . htmlspecialchars($trow['phone']) . "</th>
                                                                    <th>" . htmlspecialchars($trow['room_number']) . "</th>
                                                                    <th>" . htmlspecialchars($trow['check_in']) . "</th>
                                                                    <th>" . htmlspecialchars($trow['check_out']) . "</th>
                                                                    <th id='status-" . htmlspecialchars($trow['id']) . "'>" . htmlspecialchars($trow['status']) . "</th>
                                                                    <th>
                                                                        <button class='btn btn-success' data-toggle='modal' data-target='#confirmModal' data-id='" . htmlspecialchars($trow['id']) . "' data-message='" . htmlspecialchars(isset($trow['admin_message']) ? $trow['admin_message'] : '') . "'>Confirm</button>
                                                                        <button class='btn btn-danger' data-toggle='modal' data-target='#declineModal' data-id='" . htmlspecialchars($trow['id']) . "' data-message='" . htmlspecialchars(isset($trow['admin_message']) ? $trow['admin_message'] : '') . "'>Decline</button>
                                                                        <a href='home.php?delete=" . htmlspecialchars($trow['id']) . "' class='btn btn-warning'>Delete</a>
                                                                        <a href='reservation_details.php?id=" . htmlspecialchars($trow['id']) . "' class='btn btn-info'>View</a>
                                                                    </th>
                                                                </tr>";
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                    $rsql = "SELECT * FROM reservations WHERE status='Confirmed'";
                                    $rre = mysqli_query($con, $rsql);
                                    $r = mysqli_num_rows($rre);
                                    ?>
                                    <div class="panel panel-info">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="collapsed">
                                                    <button class="btn btn-primary" type="button">
                                                        Booked Rooms <span class="badge"><?php echo $r; ?></span>
                                                    </button>
                                                </a>
                                            </h4>
                                        </div>
                                        <div id="collapseOne" class="panel-collapse collapse" style="height: 0px;">
                                            <div class="panel-body">
                                                <?php
                                                while ($mrow = mysqli_fetch_array($rre)) {
                                                    $fid = $mrow['id'];
                                                    echo "<div class='col-md-3 col-sm-12 col-xs-12'>
                                                        <div class='panel panel-primary text-center no-boder bg-color-blue'>
                                                            <div class='panel-body'>
                                                                <i class='fa fa-users fa-5x'></i>
                                                                <h3>" . htmlspecialchars($mrow['first_name']) . " " . htmlspecialchars($mrow['last_name']) . "</h3>
                                                            </div>
                                                            <div class='panel-footer back-footer-blue'>
                                                                <a href='reservation_details.php?id=" . htmlspecialchars($fid) . "' class='btn btn-primary'>Show</a>
                                                                <a href='home.php?delete_history=" . htmlspecialchars($fid) . "' class='btn btn-danger'>Delete</a>
                                                                " . htmlspecialchars($mrow['room_number']) . "
                                                            </div>
                                                        </div>
                                                    </div>";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Confirm Modal -->
        <div class="modal fade" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel" aria-hidden="true" id="confirmModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title" id="confirmModalLabel">Confirm Booking</h4>
                    </div>
                    <form method="post">
                        <div class="modal-body">
                            <input type="hidden" id="confirm-id" name="confirm">
                            <div class="form-group">
                                <label>Admin Message</label>
                                <textarea name="admin_message" class="form-control" placeholder="Enter message"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success">Confirm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Decline Modal -->
        <div class="modal fade" tabindex="-1" role="dialog" aria-labelledby="declineModalLabel" aria-hidden="true" id="declineModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title" id="declineModalLabel">Decline Booking</h4>
                    </div>
                    <form method="post">
                        <div class="modal-body">
                            <input type="hidden" id="decline-id" name="decline">
                            <div class="form-group">
                                <label>Admin Message</label>
                                <textarea name="admin_message" class="form-control" placeholder="Enter message"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-danger">Decline</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <script>
            $('#confirmModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var message = button.data('message');
                var modal = $(this);

                // Debugging log to verify the ID
                console.log('Confirm button clicked. ID:', id);

                // Set the ID and admin message in the modal form
                modal.find('#confirm-id').val(id);
                modal.find('textarea[name="admin_message"]').val(message);
            });

            $('#declineModal').on('show.bs.modal', function (event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var message = button.data('message');
                var modal = $(this);

                // Debugging log to verify the ID
                console.log('Decline button clicked. ID:', id);

                // Set the ID and admin message in the modal form
                modal.find('#decline-id').val(id);
                modal.find('textarea[name="admin_message"]').val(message);
            });

            // Handle form submission for confirm button
            $('#confirmModal form').on('submit', function (event) {
                event.preventDefault();
                var id = $('#confirm-id').val();
                var adminMessage = $('#confirmModal textarea[name="admin_message"]').val();

                // Normalize ID
                id = (id || '').toString().trim();

                // Debugging log to verify the ID before sending
                console.log('Submitting confirm form. ID:', id);

                if (!id || isNaN(parseInt(id, 10))) {
                    alert('Invalid reservation ID');
                    return;
                }

                $.post('home.php', { confirm: id, admin_message: adminMessage }, function(response) {
                    var data = JSON.parse(response);
                    if (data.success) {
                        $('#status-' + data.id).text(data.status).removeClass().addClass('text-success');
                        $('#confirmModal').modal('hide');
                        alert(data.message);
                    } else {
                        alert(data.message);
                    }
                }).fail(function() {
                    alert('Error confirming booking');
                });
            });

            // Handle form submission for decline button
            $('#declineModal form').on('submit', function (event) {
                event.preventDefault();
                var id = $('#decline-id').val();
                var adminMessage = $('#declineModal textarea[name="admin_message"]').val();

                // Normalize ID
                id = (id || '').toString().trim();

                // Debugging log to verify the ID before sending
                console.log('Submitting decline form. ID:', id);

                if (!id || isNaN(parseInt(id, 10))) {
                    alert('Invalid reservation ID');
                    return;
                }

                $.post('home.php', { decline: id, admin_message: adminMessage }, function(response) {
                    var data = JSON.parse(response);
                    if (data.success) {
                        $('#status-' + data.id).text(data.status).removeClass().addClass('text-danger');
                        $('#declineModal').modal('hide');
                        alert(data.message);
                    } else {
                        alert(data.message);
                    }
                }).fail(function() {
                    alert('Error declining booking');
                });
            });
        </script>
        <!-- Include Bootstrap JavaScript -->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>
</html>