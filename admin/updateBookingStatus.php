<?php
function updateBookingStatus($bookingId, $action) {
    // Update the booking status in the database
    // For simplicity, we'll just print the action
    echo "Booking ID: $bookingId has been $action.";
    // Notify the user of the decision
    notifyUser($bookingId, $action);
}

function notifyUser($bookingId, $action) {
    // Logic to notify the user about the booking status
    // For simplicity, we'll just print the notification
    echo "User has been notified that booking ID: $bookingId has been $action.";
}
?>
