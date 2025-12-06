<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $package_id = $_POST['package_id'];
    $travel_date = $_POST['travel_date'];
    $travelers = $_POST['travelers'];
    $total_amount = $_POST['total_amount'];
    $payment_method = $_POST['payment_method'];
    
    // Generate Booking Reference (e.g., BK-20231201-1234)
    $booking_reference = 'BK-' . date('Ymd') . '-' . rand(1000, 9999);
    
    // Default Status
    $booking_status = 'confirmed'; 
    $payment_status = ($payment_method == 'razorpay') ? 'paid' : 'pending';

    $stmt = $conn->prepare("INSERT INTO bookings (booking_reference, user_id, package_id, travelers, total_amount, payment_status, booking_status, travel_date, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("siiidssss", $booking_reference, $user_id, $package_id, $travelers, $total_amount, $payment_status, $booking_status, $travel_date, $payment_method);

    if ($stmt->execute()) {
        header("Location: booking_confirmation.php?ref=" . $booking_reference);
        exit;
    } else {
        echo "Error processing booking: " . $conn->error;
    }
} else {
    header("Location: index.php");
    exit;
}
?>
