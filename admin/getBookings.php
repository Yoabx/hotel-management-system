<?php
function getBookings() {
    // This function should retrieve all bookings from the database
    // For simplicity, we'll return a static array
    return [
        ['id' => 1, 'price' => 100, 'status' => 'pending'],
        ['id' => 2, 'price' => 200, 'status' => 'pending'],
        ['id' => 3, 'price' => 150, 'status' => 'pending'],
        // ... more bookings ...
    ];
}
?>
