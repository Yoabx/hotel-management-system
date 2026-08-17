<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Reservation Form</title>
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
                        <h1 class="page-header">Reservation Form</h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-sm-6">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                Reservation Information
                            </div>
                            <div class="panel-body">
                                <form id="reservationForm" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label for="first_name">First Name:</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="last_name">Last Name:</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="phone">Phone:</label>
                                        <input type="text" class="form-control" id="phone" name="phone" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="email">Email:</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="room_number">Room Number:</label>
                                        <input type="text" class="form-control" id="room_number" name="room_number" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="check_in">Check In:</label>
                                        <input type="date" class="form-control" id="check_in" name="check_in" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="check_out">Check Out:</label>
                                        <input type="date" class="form-control" id="check_out" name="check_out" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="status">Status:</label>
                                        <select class="form-control" id="status" name="status">
                                            <option value="Not Confirmed">Not Confirmed</option>
                                            <option value="Confirmed">Confirmed</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="payment_screenshot">Payment Screenshot:</label>
                                        <input type="file" class="form-control" id="payment_screenshot" name="payment_screenshot" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="id_image">National ID or Passport Image:</label>
                                        <input type="file" class="form-control" id="id_image" name="id_image" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </form>
                                <div id="responseMessage" style="margin-top: 20px;"></div>
                            </div>
                        </div>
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
    <script>
        $(document).ready(function() {
            $('#reservationForm').on('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    url: 'reservation_handler.php',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        var res = JSON.parse(response);
                        if (res.status == 'success') {
                            $('#responseMessage').html(
                                '<div class="card">' +
                                    '<div class="card-body">' +
                                        '<h5 class="card-title">Success</h5>' +
                                        '<p class="card-text">' + res.message + '</p>' +
                                        '<a href="../index.php" class="btn btn-primary">Return to Main Website</a>' +
                                    '</div>' +
                                '</div>'
                            );
                        } else {
                            $('#responseMessage').html('<div class="alert alert-danger">' + res.message + '</div>');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>
