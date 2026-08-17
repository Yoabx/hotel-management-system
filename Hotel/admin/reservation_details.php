<?php
include('db.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = $con->prepare("SELECT * FROM reservations WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();
    $row = $result->fetch_assoc();

    $firstName = isset($row['first_name']) ? $row['first_name'] : 'N/A';
    $lastName = isset($row['last_name']) ? $row['last_name'] : 'N/A';
    $paymentScreenshot = isset($row['payment_screenshot']) ? $row['payment_screenshot'] : 'N/A';
    $passportIdImage = isset($row['passport_id_image']) ? $row['passport_id_image'] : 'N/A';
    $typeOfRoom = isset($row['type_of_room']) ? $row['type_of_room'] : 'N/A';
    $beddingType = isset($row['bedding_type']) ? $row['bedding_type'] : 'N/A';
    $passportCountry = isset($row['passport_country']) ? $row['passport_country'] : 'N/A';
}

if (isset($_POST['delete'])) {
    $deleteQuery = $con->prepare("DELETE FROM reservations WHERE id = ?");
    $deleteQuery->bind_param("i", $id);
    if ($deleteQuery->execute()) {
        echo "<script type='text/javascript'> alert('Reservation deleted successfully'); window.location.href='home.php'; </script>";
    } else {
        echo "<script type='text/javascript'> alert('Error deleting reservation'); </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Details</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/custom-styles.css" rel="stylesheet" />
    <style>
        .card {
            margin-top: 20px;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .card-body {
            padding: 20px;
            background-color: #f9f9f9;
        }
        .card-title {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }
        .table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .table th, .table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .btn-back, .btn-delete {
            margin-top: 20px;
            display: block;
            width: 100%;
            text-align: center;
        }
        .btn-delete {
            background-color: #d9534f;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card mt-5">
            <div class="card-body">
                <h5 class="card-title">Reservation Details</h5>
                <table class="table">
                    <tr>
                        <th>First Name</th>
                        <td><?php echo $firstName; ?></td>
                    </tr>
                    <tr>
                        <th>Last Name</th>
                        <td><?php echo $lastName; ?></td>
                    </tr>
                    <tr>
                        <th>Phone</th>
                        <td><?php echo $row['phone']; ?></td>
                    </tr>
                    <tr>
                        <th>Room Number</th>
                        <td><?php echo $row['room_number']; ?></td>
                    </tr>
                    <tr>
                        <th>Check In</th>
                        <td><?php echo isset($row['check_in']) ? $row['check_in'] : 'N/A'; ?></td>
                    </tr>
                    <tr>
                        <th>Check Out</th>
                        <td><?php echo isset($row['check_out']) ? $row['check_out'] : 'N/A'; ?></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td><?php echo $row['status']; ?></td>
                    </tr>
                    <tr>
                        <th>Payment Screenshot</th>
                        <td><a href="<?php echo $paymentScreenshot; ?>" target="_blank">View</a></td>
                    </tr>
                    <tr>
                        <th>National ID or Passport Image</th>
                        <td><a href="<?php echo $passportIdImage; ?>" target="_blank">View</a></td>
                    </tr>
                    <tr>
                        <th>Type Of Room</th>
                        <td><?php echo $typeOfRoom; ?></td>
                    </tr>
                    <tr>
                        <th>Bedding Type</th>
                        <td><?php echo $beddingType; ?></td>
                    </tr>
                    <tr>
                        <th>Nationality</th>
                        <td><?php echo isset($row['nationality']) ? ($row['nationality'] == 'Ethiopian' ? 'Ethiopian' : 'Not Ethiopian') : 'N/A'; ?></td>
                    </tr>
                    <tr>
                        <th>Passport Country</th>
                        <td><?php echo $passportCountry; ?></td>
                    </tr>
                </table>
                <form method="post" action="">
                    <button type="submit" name="delete" class="btn btn-danger btn-delete">Delete Reservation</button>
                </form>
                <a href="home.php" class="btn btn-primary btn-back">Back to Status</a>
            </div>
        </div>
    </div>
    <script src="assets/js/jquery-1.10.2.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script src="assets/js/custom-scripts.js"></script>
</body>
</html>
