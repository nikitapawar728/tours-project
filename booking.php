<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=packages.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $package_id = $_POST['package_id'];
    $travel_date = $_POST['travel_date'];
    $travelers = $_POST['travelers'];

    // Fetch Package Details
    $stmt = $conn->prepare("SELECT * FROM packages WHERE id = ?");
    $stmt->bind_param("i", $package_id);
    $stmt->execute();
    $package = $stmt->get_result()->fetch_assoc();

    $total_amount = $package['price'] * $travelers;
} else {
    header("Location: packages.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand">
                <i class="fas fa-plane-departure"></i> <span><?php echo SITE_NAME; ?></span>
            </a>
        </div>
    </nav>

    <div class="container" style="margin-top: 100px; margin-bottom: 50px;">
        <h1 style="margin-bottom: 2rem;">Confirm Your Booking</h1>
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
            <!-- Booking Form -->
            <div>
                <form action="process_booking.php" method="POST" id="bookingForm">
                    <input type="hidden" name="package_id" value="<?php echo $package['id']; ?>">
                    <input type="hidden" name="travel_date" value="<?php echo $travel_date; ?>">
                    <input type="hidden" name="travelers" value="<?php echo $travelers; ?>">
                    <input type="hidden" name="total_amount" value="<?php echo $total_amount; ?>">

                    <div class="bg-white" style="padding: 2rem; border-radius: 1rem; box-shadow: var(--shadow-sm); margin-bottom: 2rem;">
                        <h3>Traveler Details</h3>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" class="form-control" value="<?php echo $_SESSION['user_name']; ?>" readonly>
                            </div>
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" class="form-control" value="user@example.com" readonly> <!-- Fetch real email in production -->
                            </div>
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="tel" class="form-control" placeholder="+91..." required>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white" style="padding: 2rem; border-radius: 1rem; box-shadow: var(--shadow-sm); margin-bottom: 2rem;">
                        <h3>Payment Method</h3>
                        <div style="margin-top: 1rem;">
                            <label style="display: flex; align-items: center; gap: 1rem; padding: 1rem; border: 1px solid var(--gray-200); border-radius: 0.5rem; cursor: pointer;">
                                <input type="radio" name="payment_method" value="razorpay" checked>
                                <span><i class="fas fa-credit-card"></i> Pay Online (Credit/Debit/UPI)</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 1rem; padding: 1rem; border: 1px solid var(--gray-200); border-radius: 0.5rem; cursor: pointer; margin-top: 0.5rem;">
                                <input type="radio" name="payment_method" value="offline">
                                <span><i class="fas fa-money-bill"></i> Pay Later / Offline</span>
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; margin-top: 1.5rem;">Pay & Confirm ₹<?php echo number_format($total_amount); ?></button>
                    </div>
                </form>
            </div>

            <!-- Booking Summary -->
            <div>
                <div class="bg-white" style="padding: 2rem; border-radius: 1rem; box-shadow: var(--shadow-md); position: sticky; top: 100px;">
                    <h3>Booking Summary</h3>
                    <div style="margin-top: 1.5rem;">
                        <img src="<?php echo $package['featured_image']; ?>" style="width: 100%; height: 150px; object-fit: cover; border-radius: 0.5rem; margin-bottom: 1rem;">
                        <h4><?php echo $package['title']; ?></h4>
                        <div style="margin-top: 1rem; font-size: 0.95rem; color: var(--gray-600);">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span>Date:</span>
                                <span style="font-weight: 600; color: var(--gray-800);"><?php echo date('d M Y', strtotime($travel_date)); ?></span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span>Duration:</span>
                                <span style="font-weight: 600; color: var(--gray-800);"><?php echo $package['duration_days']; ?> Days</span>
                            </div>
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span>Travelers:</span>
                                <span style="font-weight: 600; color: var(--gray-800);"><?php echo $travelers; ?> Person(s)</span>
                            </div>
                            <hr style="margin: 1rem 0; border-color: var(--gray-200);">
                            <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: 700; color: var(--primary);">
                                <span>Total:</span>
                                <span>₹<?php echo number_format($total_amount); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
