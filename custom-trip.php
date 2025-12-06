<?php
session_start();
require_once 'db.php';
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $destination = $_POST['destination'];
    $duration = $_POST['duration'];
    $travelers = $_POST['travelers'];
    $budget = $_POST['budget'];
    $message = $_POST['message'];
    
    $stmt = $conn->prepare("INSERT INTO custom_trips (name, email, phone, destination, duration_days, travelers, budget, message) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssiiss", $name, $email, $phone, $destination, $duration, $travelers, $budget, $message);
    
    if ($stmt->execute()) {
        $msg = "success";
    } else {
        $msg = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plan Custom Trip - <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand">
                <i class="fas fa-plane-departure"></i> <span><?php echo SITE_NAME; ?></span>
            </a>
            <ul class="navbar-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="packages.php">Packages</a></li>
                <li><a href="custom-trip.php" class="active">Custom Trip</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
    </nav>

    <div class="container" style="margin-top: 100px; margin-bottom: 50px; max-width: 800px;">
        <div class="text-center mb-2">
            <h1>Plan Your Dream Vacation</h1>
            <p>Tell us what you want, and our experts will craft the perfect itinerary for you.</p>
        </div>

        <?php if($msg == 'success'): ?>
            <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; text-align: center;">
                <strong>Request Submitted!</strong> Our travel experts will contact you shortly with a custom quote.
            </div>
        <?php elseif($msg == 'error'): ?>
            <div style="background: #fef2f2; color: #b91c1c; padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; text-align: center;">
                Something went wrong. Please try again.
            </div>
        <?php endif; ?>

        <div class="bg-white" style="padding: 2.5rem; border-radius: 1.5rem; box-shadow: var(--shadow-lg);">
            <form method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div class="form-group">
                        <label>Your Name</label>
                        <input type="text" name="name" class="form-control" required placeholder="John Doe">
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" required placeholder="john@example.com">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" class="form-control" required placeholder="+91...">
                    </div>
                    <div class="form-group">
                        <label>Destination</label>
                        <input type="text" name="destination" class="form-control" required placeholder="e.g. Maldives, Europe...">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div class="form-group">
                        <label>Duration (Days)</label>
                        <input type="number" name="duration" class="form-control" placeholder="5">
                    </div>
                    <div class="form-group">
                        <label>Travelers</label>
                        <input type="number" name="travelers" class="form-control" placeholder="2">
                    </div>
                    <div class="form-group">
                        <label>Budget Per Person</label>
                        <select name="budget" class="form-control">
                            <option value="economy">Economy</option>
                            <option value="standard" selected>Standard</option>
                            <option value="luxury">Luxury</option>
                            <option value="premium">Premium</option>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 2rem;">
                    <label>Special Requirements / Message</label>
                    <textarea name="message" class="form-control" rows="4" placeholder="Tell us about your preferences, activities, specific hotels, etc."></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">Get Free Quote</button>
            </form>
        </div>
    </div>
</body>
</html>
