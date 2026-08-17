<?php
// Sample data for rooms (you can replace this with dynamic data from a database)
$rooms = [
    ['image' => 'images/1V5A7399.jpg', 'number' => '001', 'floor' => '1st Floor', 'price' => '5400 ETB'],
    ['image' => 'images/1V5A7398.jpg', 'number' => '002', 'floor' => '1st Floor', 'price' => '5500 ETB'],
    ['image' => 'images/1V5A7389.jpg', 'number' => '003', 'floor' => '1st Floor', 'price' => '5600 ETB'],
    // Add more rooms as needed
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Listings</title>
    <link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
    <link href="css/font-awesome.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f9;
            color: #333;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        h1 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .card {
            width: calc(33.33% - 20px);
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-content {
            padding: 15px;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .card-info {
            font-size: 0.9rem;
            color: #7f8c8d;
            margin-bottom: 10px;
        }

        .card-price {
            font-size: 1.1rem;
            color: #27ae60;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .card {
                width: calc(50% - 20px);
            }
        }

        @media (max-width: 480px) {
            .card {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <div class="w3_navigation">
        <div class="container-fluid">
            <nav class="navbar navbar-default">
                <div class="navbar-header navbar-left">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <h1><a class="navbar-brand" href="index.php">
                        <img src="images\Adobe Express - file.png" alt="Logo" style="display:inline-block; height:40px; margin-right:10px;">
                        <span style="font-family: 'ModernFont', sans-serif; color: black; font-size: 23px; font-weight: bold;">Burqito</span>
                    </a></h1>
                </div>
                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse navbar-right" id="bs-example-navbar-collapse-1">
                    <nav class="menu menu--iris">
                        <ul class="nav navbar-nav menu__list">
                            <li class="menu__item"><a href="index.php" class="menu__link">Home</a></li>
                            <li class="menu__item"><a href="index.php#about" class="menu__link scroll">About</a></li>
                            <li class="menu__item"><a href="index.php#team" class="menu__link scroll">Team</a></li>
                            <li class="menu__item"><a href="index.php#gallery" class="menu__link scroll">Gallery</a></li>
                            <li class="menu__item menu__item--current"><a href="rooms.php" class="menu__link">Rooms</a></li>
                            <li class="menu__item"><a href="index.php#contact" class="menu__link scroll">Contact Us</a></li>
                        </ul>
                    </nav>
                </div>
            </nav>
        </div>
    </div>
    <!-- //Navbar -->

    <h1 style = "margin-top : 60px;"  >Available Rooms</h1>
    <p><strong>Book your room based on this information.</strong></p>
    <div class="container">
        <?php foreach ($rooms as $room): ?>
            <div class="card">
                <img src="<?php echo htmlspecialchars($room['image']); ?>" alt="Room Image">
                <div class="card-content">
                    <div class="card-title">Room <?php echo htmlspecialchars($room['number']); ?></div>
                    <div class="card-info"><?php echo htmlspecialchars($room['floor']); ?></div>
                    <div class="card-price"><?php echo htmlspecialchars($room['price']); ?></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Include Bootstrap JS for the navbar toggler -->
    <script type="text/javascript" src="js/jquery-2.1.4.min.js"></script>
    <script type="text/javascript" src="js/bootstrap-3.1.1.min.js"></script>
</body>

</html>
