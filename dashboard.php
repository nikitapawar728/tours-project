<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_query = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user = $user_query->fetch_assoc();

// Fetch Bookings
$bookings_query = "SELECT b.*, p.title, p.destination, p.featured_image FROM bookings b JOIN packages p ON b.package_id = p.id WHERE b.user_id = $user_id ORDER BY b.created_at DESC";
$bookings_result = $conn->query($bookings_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand">
                <i class="fas fa-plane-departure"></i> <span><?php echo SITE_NAME; ?></span>
            </a>
            <div class="navbar-actions">
                <span style="font-weight: 600; margin-right: 1rem;">Welcome, <?php echo htmlspecialchars($user['name']); ?></span>
                <a href="logout.php" class="btn btn-sm btn-outline">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 100px; margin-bottom: 50px;">
        <h1 style="margin-bottom: 2rem;">My Dashboard</h1>

        <div style="display: grid; grid-template-columns: 250px 1fr; gap: 2rem;">
            <!-- Sidebar -->
            <aside>
                <div class="bg-white" style="padding: 1.5rem; border-radius: 1rem; box-shadow: var(--shadow-sm);">
                    <ul style="list-style: none;">
                        <li style="margin-bottom: 1rem;"><a href="dashboard.php" style="font-weight: 600; color: var(--primary);"><i class="fas fa-suitcase"></i> My Bookings</a></li>
                        <li style="margin-bottom: 1rem;"><a href="#" style="color: var(--gray-600);"><i class="fas fa-heart"></i> Wishlist</a></li>
                        <li style="margin-bottom: 1rem;"><a href="#" style="color: var(--gray-600);"><i class="fas fa-user-circle"></i> Profile Settings</a></li>
                    </ul>
                </div>
            </aside>

            <!-- Bookings List -->
            <div>
                <?php if ($bookings_result->num_rows > 0): ?>
                    <h3 style="margin-bottom: 1.5rem;">Your Trips</h3>
                    <?php while ($booking = $bookings_result->fetch_assoc()): ?>
                        <div class="bg-white" style="display: grid; grid-template-columns: 200px 1fr auto; gap: 1.5rem; padding: 1.5rem; border-radius: 1rem; box-shadow: var(--shadow-sm); margin-bottom: 1.5rem; align-items: center;">
                            <img src="<?php echo $booking['featured_image']; ?>" style="width: 100%; height: 120px; object-fit: cover; border-radius: 0.5rem;">
                            
                            <div>
                                <h4 style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($booking['title']); ?></h4>
                                <div style="color: var(--gray-600); font-size: 0.9rem; margin-bottom: 0.5rem;">
                                    <i class="fas fa-calendar"></i> <?php echo date('d M Y', strtotime($booking['travel_date'])); ?>
                                    &nbsp;|&nbsp; Ref: <?php echo $booking['booking_reference']; ?>
                                </div>
                                <div style="display: flex; gap: 1rem;">
                                    <span style="font-size: 0.85rem; padding: 0.25rem 0.75rem; border-radius: 1rem; background: var(--gray-100);">Amount: ₹<?php echo number_format($booking['total_amount']); ?></span>
                                    <span style="font-size: 0.85rem; padding: 0.25rem 0.75rem; border-radius: 1rem; background: <?php echo $booking['booking_status'] == 'confirmed' ? '#dcfce7' : '#fef9c3'; ?>; color: <?php echo $booking['booking_status'] == 'confirmed' ? '#166534' : '#854d0e'; ?>;">
                                        <?php echo ucfirst($booking['booking_status']); ?>
                                    </span>
                                </div>
                            </div>

                            <a href="booking_confirmation.php?ref=<?php echo $booking['booking_reference']; ?>" class="btn btn-outline btn-sm">View Ticket</a>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="text-align: center; padding: 4rem; background: white; border-radius: 1rem;">
                        <h3>No bookings yet</h3>
                        <p>You haven't booked any trips yet. Explore our packages!</p>
                        <a href="packages.php" class="btn btn-primary mt-1">Explore Packages</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
