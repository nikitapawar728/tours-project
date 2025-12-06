<?php
session_start();
require_once 'db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: packages.php");
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM packages WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: packages.php");
    exit;
}

$package = $result->fetch_assoc();

// Update Views
$conn->query("UPDATE packages SET views = views + 1 WHERE id = $id");

// Calculate Discount
$discount = 0;
if ($package['original_price'] > $package['price']) {
    $discount = round((($package['original_price'] - $package['price']) / $package['original_price']) * 100);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($package['title']); ?> - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand">
                <i class="fas fa-plane-departure"></i>
                <span><?php echo SITE_NAME; ?></span>
            </a>
            <ul class="navbar-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="packages.php" class="active">Packages</a></li>
                <li><a href="custom-trip.php">Custom Trip</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- Header Image -->
    <div style="height: 400px; position: relative; margin-top: 80px;">
        <img src="<?php echo $package['featured_image']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
        <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0,0,0,0.8), transparent); padding: 4rem 0 2rem;">
            <div class="container">
                <h1 style="color: white; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($package['title']); ?></h1>
                <div style="color: rgba(255,255,255,0.9); font-size: 1.1rem;">
                    <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($package['destination']); ?> &nbsp;|&nbsp; 
                    <i class="fas fa-clock"></i> <?php echo $package['duration_days']; ?> Days / <?php echo $package['duration_nights']; ?> Nights
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 3rem;">
                
                <!-- Main Content -->
                <div>
                    <!-- Overview -->
                    <div class="bg-white" style="padding: 2rem; border-radius: 1rem; box-shadow: var(--shadow-sm); margin-bottom: 2rem;">
                        <h2>Overview</h2>
                        <p><?php echo nl2br(htmlspecialchars($package['detailed_description'])); ?></p>
                        
                        <h3 class="mt-2">Highlights</h3>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-check-circle text-success"></i> <?php echo $package['duration_days']; ?> Days of Adventure
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-check-circle text-success"></i> Premium Accommodation
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-check-circle text-success"></i> Guided Tours
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-check-circle text-success"></i> All Transfers Included
                            </div>
                        </div>
                    </div>

                    <!-- Inclusions -->
                    <div class="bg-white" style="padding: 2rem; border-radius: 1rem; box-shadow: var(--shadow-sm); margin-bottom: 2rem;">
                        <h2>What's Included</h2>
                        <ul style="list-style: none; margin-top: 1rem;">
                            <?php 
                            $inclusions = explode(',', $package['inclusions']);
                            foreach($inclusions as $inc): 
                            ?>
                                <li style="margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem;">
                                    <i class="fas fa-check text-success"></i> <?php echo trim($inc); ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <!-- Booking Sidebar -->
                <aside>
                    <div class="bg-white" style="padding: 2rem; border-radius: 1rem; box-shadow: var(--shadow-md); position: sticky; top: 100px;">
                        <div style="text-align: center; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--gray-200);">
                            <?php if ($discount > 0): ?>
                                <span style="background: var(--danger); color: white; padding: 0.25rem 0.5rem; border-radius: 1rem; font-size: 0.875rem; font-weight: bold;"><?php echo $discount; ?>% OFF</span>
                                <div style="color: var(--gray-500); text-decoration: line-through; margin-top: 0.5rem;">₹<?php echo number_format($package['original_price']); ?></div>
                            <?php endif; ?>
                            <div style="font-size: 2.5rem; font-weight: 700; color: var(--primary);">₹<?php echo number_format($package['price']); ?> <small style="font-size: 1rem; display: block; color: var(--gray-600);">per person</small></div>
                        </div>

                        <form action="booking.php" method="POST">
                            <input type="hidden" name="package_id" value="<?php echo $package['id']; ?>">
                            
                            <div class="filter-group">
                                <label>Travel Date</label>
                                <input type="date" name="travel_date" required min="<?php echo date('Y-m-d'); ?>">
                            </div>

                            <div class="filter-group">
                                <label>Travelers</label>
                                <input type="number" name="travelers" min="1" max="<?php echo $package['available_seats']; ?>" value="1" required class="form-control" style="width: 100%; padding: 0.75rem; border: 1px solid var(--gray-200); border-radius: 0.5rem;">
                            </div>

                            <div style="margin-top: 1rem;">
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">Proceed to Book</button>
                                <?php else: ?>
                                    <a href="login.php?redirect=package-detail.php?id=<?php echo $id; ?>" class="btn btn-primary" style="width: 100%; text-align: center; padding: 1rem;">Login to Book</a>
                                <?php endif; ?>
                            </div>
                        </form>
                        
                        <div style="margin-top: 1.5rem; text-align: center;">
                            <a href="https://wa.me/<?php echo str_replace('+','', WHATSAPP_NUMBER); ?>?text=I'm interested in <?php echo urlencode($package['title']); ?>" class="btn btn-outline" style="width: 100%; color: #25D366; border-color: #25D366;">
                                <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
