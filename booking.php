<?php
function generateRandomPrice($roomInfo) {
    // Generate a random price between 50 and 500 based on room info
    return rand(50, 500);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $roomInfo = $_POST['room_info']; // Assuming room_info is part of the form data
    $price = generateRandomPrice($roomInfo);
    echo "The price for the room is: $" . $price;
    // Save booking request to the database with status 'pending'
    saveBookingRequest($roomInfo, $price);
}

function saveBookingRequest($roomInfo, $price) {
    // Save the booking request to the database with status 'pending'
    // For simplicity, we'll just print the booking info
    echo "Booking request saved with price: $" . $price;
}

function checkBookingStatus($bookingId) {
    // Check the booking status from the database
    // For simplicity, we'll return a static status
    return 'confirmed'; // or 'declined'
}

$bookingId = 1; // Assuming we have the booking ID
$status = checkBookingStatus($bookingId);
echo "Your booking has been " . $status . ".";
?>
