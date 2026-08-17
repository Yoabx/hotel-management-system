<?php
include('db.php');

if (isset($_POST['submit'])) {
    $firstName = $_POST['fname'];
    $lastName = $_POST['lname'];
    $username = $_POST['username'];
    $phone = $_POST['phone'];
    $roomNumber = $_POST['room_number'];
    $checkIn = $_POST['cin'];
    $checkOut = $_POST['cout'];
    $paymentScreenshot = $_FILES['payment_screenshot']['name'];
    $passportIdImage = $_FILES['id_image']['name'];
    $typeOfRoom = $_POST['troom'];
    $beddingType = $_POST['bed'];
    $nationality = $_POST['nation'];
    $passportCountry = $_POST['country'];

    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $targetFilePayment = $targetDir . basename($paymentScreenshot);
    $targetFileId = $targetDir . basename($passportIdImage);

    if (move_uploaded_file($_FILES['payment_screenshot']['tmp_name'], $targetFilePayment) && move_uploaded_file($_FILES['id_image']['tmp_name'], $targetFileId)) {
        $insertQuery = $con->prepare("INSERT INTO reservations (first_name, last_name, username, phone, room_number, check_in, check_out, payment_screenshot, passport_id_image, type_of_room, bedding_type, nationality, passport_country) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $insertQuery->bind_param("sssssssssssss", $firstName, $lastName, $username, $phone, $roomNumber, $checkIn, $checkOut, $targetFilePayment, $targetFileId, $typeOfRoom, $beddingType, $nationality, $passportCountry);

        if ($insertQuery->execute()) {
            echo "<script type='text/javascript'> alert('Reservation added successfully')</script>";
        } else {
            echo "<script type='text/javascript'> alert('Error adding reservation: " . $insertQuery->error . "')</script>";
        }
    } else {
        echo "<script type='text/javascript'> alert('Error uploading files')</script>";
    }
}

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
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>RESERVATION BURQITO HOTEL</title>
	<!-- Bootstrap Styles-->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
     <!-- FontAwesome Styles-->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
        <!-- Custom Styles-->
    <link href="assets/css/custom-styles.css" rel="stylesheet" />
     <!-- Google Fonts-->
   <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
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
    <div id="wrapper">
        <nav class="navbar-default navbar-side" role="navigation">
            <div class="sidebar-collapse">
                <ul class="nav" id="main-menu">

                    <li>
                        <a href="../index.php"><i class="fa fa-home"></i> Homepage</a>
                    </li>
                    <!-- Removed reservation sidebar menu link -->
					</ul>

            </div>

        </nav>
       
        <div id="page-wrapper" >
            <div id="page-inner">
			 <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-header">
                            RESERVATION <small></small>
                        </h1>
                        <p style="font-weight: bold; color: red;">
                            Please visit the <a href="../rooms.php">Rooms</a> page to consider your room choice and to know the available ones in the hotel with full information.
                        </p>
                    </div>
                </div> 
                 
                                 
            <div class="row">
                
                <div class="col-md-5 col-sm-5">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            PERSONAL INFORMATION
                        </div>
                        <div class="panel-body">
						<form name="form" method="post" action="reservation.php" enctype="multipart/form-data">
                            <div class="form-group">
                                            <label>Title*</label>
                                            <select name="title" class="form-control" required >
												<option value selected ></option>
                                                <option value="Dr.">Dr.</option>
                                                <option value="Miss.">Miss.</option>
                                                <option value="Mr.">Mr.</option>
                                                <option value="Mrs.">Mrs.</option>
												<option value="Prof.">Prof.</option>
												<option value="Rev .">Rev .</option>
												<option value="Rev . Fr">Rev . Fr .</option>
                                            </select>
                              </div>
							  <div class="form-group">
                                            <label>First Name</label>
                                            <input name="fname" class="form-control" required>
                                            
                               </div>
							   <div class="form-group">
                                            <label>Last Name</label>
                                            <input name="lname" class="form-control" required>
                                            
                               </div>
							   <div class="form-group">
                                            <label>Username</label>
                                            <input name="username" class="form-control" required>
                               </div>
							   <div class="form-group">
                                            <label>Nationality*</label>
                                            <label class="radio-inline">
                                                <input type="radio" name="nation"  value="Ethiopian" checked="">Ethiopian
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="nation"  value="Non Ethiopian">Non Ethiopian
                                            </label>
                         
                                </div>
								<?php

								$countries = array("Afghanistan", "Albania", "Algeria", "American Samoa", "Andorra", "Angola", "Anguilla", "Antarctica", "Antigua and Barbuda", "Argentina", "Armenia", "Aruba", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia and Herzegowina", "Botswana", "Bouvet Island", "Brazil", "British Indian Ocean Territory", "Brunei Darussalam", "Bulgaria", "Burkina Faso", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Cayman Islands", "Central African Republic", "Chad", "Chile", "China", "Christmas Island", "Cocos (Keeling) Islands", "Colombia", "Comoros", "Congo", "Congo, the Democratic Republic of the", "Cook Islands", "Costa Rica", "Cote d'Ivoire", "Croatia (Hrvatska)", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Falkland Islands (Malvinas)", "Faroe Islands", "Fiji", "Finland", "France", "France Metropolitan", "French Guiana", "French Polynesia", "French Southern Territories", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Gibraltar", "Greece", "Greenland", "Grenada", "Guadeloupe", "Guam", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Heard and Mc Donald Islands", "Holy See (Vatican City State)", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran (Islamic Republic of)", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, Democratic People's Republic of", "Korea, Republic of", "Kuwait", "Kyrgyzstan", "Lao, People's Democratic Republic", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libyan Arab Jamahiriya", "Liechtenstein", "Lithuania", "Luxembourg", "Macau", "Macedonia, The Former Yugoslav Republic of", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Martinique", "Mauritania", "Mauritius", "Mayotte", "Mexico", "Micronesia, Federated States of", "Moldova, Republic of", "Monaco", "Mongolia", "Montserrat", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "Netherlands Antilles", "New Caledonia", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Niue", "Norfolk Island", "Northern Mariana Islands", "Norway", "Oman", "Pakistan", "Palau", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Pitcairn", "Poland", "Portugal", "Puerto Rico", "Qatar", "Reunion", "Romania", "Russian Federation", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia", "Saint Vincent and the Grenadines", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Seychelles", "Sierra Leone", "Singapore", "Slovakia (Slovak Republic)", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Georgia and the South Sandwich Islands", "Spain", "Sri Lanka", "St. Helena", "St. Pierre and Miquelon", "Sudan", "Suriname", "Svalbard and Jan Mayen Islands", "Swaziland", "Sweden", "Switzerland", "Syrian Arab Republic", "Taiwan, Province of China", "Tajikistan", "Tanzania, United Republic of", "Thailand", "Togo", "Tokelau", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Turks and Caicos Islands", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "United States Minor Outlying Islands", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Virgin Islands (British)", "Virgin Islands (U.S.)", "Wallis and Futuna Islands", "Western Sahara", "Yemen", "Yugoslavia", "Zambia", "Zimbabwe");

								?>
								<div class="form-group">
                                            <label>Passport Country*</label>
                                            <select name="country" class="form-control" required>
												<option value selected ></option>
                                                <?php
												foreach($countries as $key => $value):
												echo '<option value="'.$value.'">'.$value.'</option>'; //close your tags!!
												endforeach;
												?>
                                            </select>
								</div>
								<div class="form-group">
                                            <label>Phone Number</label>
                                            <input name="phone" type ="text" class="form-control" required>
                                            
                               </div>
							   <div class="form-group">
                                            <label>Payment Screenshot</label>
                                            <input name="payment_screenshot" type="file" class="form-control" required>
                               </div>
							   <div class="form-group">
                                            <label>Room Number</label>
                                            <input type="text" name="room_number" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                            <label>National ID or Passport Image</label>
                                            <input type="file" name="id_image" class="form-control" required>
                                    </div>
                        </div>
                        
                    </div>
                </div>
                
                  
            <div class="row">
                <div class="col-md-6 col-sm-6">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            RESERVATION INFORMATION
                        </div>
                        <div class="panel-body">
								<div class="form-group">
                                            <label>Type Of Room *</label>
                                            <select name="troom"  class="form-control" required>
												<option value selected ></option>
                                                <option value="Superior Room">SUPERIOR ROOM</option>
                                                <option value="Deluxe Room">DELUXE ROOM</option>
												<option value="Guest House">GUEST HOUSE</option>
												<option value="Single Room">SINGLE ROOM</option>
                                            </select>
                              </div>
							  <div class="form-group">
                                            <label>Bedding Type</label>
                                            <select name="bed" class="form-control" required>
												<option value selected ></option>
                                                <option value="Single">Single</option>
                                                <option value="Double">Double</option>
												<option value="Triple">Triple</option>
                                                <option value="Quad">Quad</option>
												<option value="None">None</option>
                                                
                                             
                                            </select>
                              </div>
							  <div class="form-group">
                                            <label>No.of Rooms *</label>
                                            <select name="nroom" class="form-control" required>
												<option value selected ></option>
                                                <option value="1">1</option>
                                                <option value="2">2</option>
												<option value="3">3</option>
												<option value="4">4</option>
												<option value="5">5</option>
												<option value="6">6</option>
												<option value="7">7</option>
                                            </select>
                              </div>
							 
							 
							  
							  <div class="form-group">
                                            <label>Check-In</label>
                                            <input name="cin" type ="date" class="form-control">
                                            
                               </div>
							   <div class="form-group">
                                            <label>Check-Out</label>
                                            <input name="cout" type ="date" class="form-control">
                                            
                               </div>
                       </div>
                        
                    </div>
                </div>
				
				
                <div class="col-md-12 col-sm-12">
                    <div class="well">
                        <h4>HUMAN VERIFICATION</h4>
                        <p>Type Below this code <?php $Random_code=rand(); echo$Random_code; ?> </p><br />
						<p>Enter the random code<br /></p>
							<input  type="text" name="code1" title="random code" />
							<input type="hidden" name="code" value="<?php echo $Random_code; ?>" />
						<input type="submit" name="submit" class="btn btn-primary">
						<?php
							if(isset($_POST['submit'])) {
								$code1 = $_POST['code1'];
								$code = $_POST['code']; 
								if($code1 != $code) {
									$msg = "Invalid code"; 
								} else {
									$con = mysqli_connect("localhost", "root", "", "hotel");
									// Check if the username column exists
									$checkColumn = "SHOW COLUMNS FROM roombook LIKE 'username'";
									$columnResult = mysqli_query($con, $checkColumn);
									if (mysqli_num_rows($columnResult) == 0) {
										// Add the username column if it doesn't exist
										$addColumn = "ALTER TABLE roombook ADD username VARCHAR(255) NOT NULL";
										mysqli_query($con, $addColumn);
									}
									$check = "SELECT * FROM roombook WHERE username = '$_POST[username]'";
									$rs = mysqli_query($con, $check);
									if ($rs) {
										$data = mysqli_fetch_array($rs, MYSQLI_NUM);
										if ($data && $data[0] > 1) {
											echo "<script type='text/javascript'> alert('User Already Exists')</script>";
										} else {
											$new = "Not Conform";
											$paymentScreenshot = $_FILES['payment_screenshot']['name'];
											$targetDir = "uploads/";
											if (!is_dir($targetDir)) {
												mkdir($targetDir, 0777, true);
											}
											$targetFile = $targetDir . basename($paymentScreenshot);
											if (move_uploaded_file($_FILES['payment_screenshot']['tmp_name'], $targetFile)) {
												// File uploaded successfully
											} else {
												echo "<script type='text/javascript'> alert('Error uploading payment screenshot')</script>";
											}
											$newUser = "INSERT INTO `roombook`(`Title`, `FName`, `LName`, `Username`, `National`, `Country`, `Phone`, `TRoom`, `Bed`, `NRoom`, `cin`, `cout`, `stat`, `nodays`, `payment_screenshot`) VALUES ('$_POST[title]','$_POST[fname]','$_POST[lname]','$_POST[username]','$_POST[nation]','$_POST[country]','$_POST[phone]','$_POST[troom]','$_POST[bed]','$_POST[nroom]','$_POST[cin]','$_POST[cout]','$new',datediff('$_POST[cout]','$_POST[cin]'),'$targetFile')";
											if (mysqli_query($con, $newUser)) {
												echo "<script type='text/javascript'> alert('Your Booking application has been sent')</script>";
											} else {
												echo "<script type='text/javascript'> alert('Error adding user in database')</script>";
											}
										}
									} else {
										echo "<script type='text/javascript'> alert('Error executing query')</script>";
									}
									$msg = "Your code is correct";
								}
							}
						?>
						</form>
							
                    </div>
                </div>
            </div>
           
                
                </div>
                    
            
				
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
    <!-- Metis Menu Js -->
    <script src="assets/js/jquery.metisMenu.js"></script>
      <!-- Custom Js -->
    <script src="assets/js/custom-scripts.js"></script>
    
   
</body>
</html>
