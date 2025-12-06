<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand">
                <i class="fas fa-plane-departure"></i> <span><?php echo SITE_NAME; ?></span>
            </a>
            <ul class="navbar-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="packages.php">Packages</a></li>
                <li><a href="custom-trip.php">Custom Trip</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php" class="active">Contact</a></li>
            </ul>
        </div>
    </nav>

    <div class="container" style="margin-top: 100px; margin-bottom: 50px;">
        <div style="text-align: center; margin-bottom: 3rem;">
            <h1>Get in Touch</h1>
            <p>We're here to help you plan your next adventure</p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
            <!-- Contact Info -->
            <div class="bg-white" style="padding: 2.5rem; border-radius: 1.5rem; box-shadow: var(--shadow-sm);">
                <div style="margin-bottom: 2rem;">
                    <h3><i class="fas fa-map-marker-alt" style="color: var(--primary); margin-right: 0.5rem;"></i> Visit Us</h3>
                    <p style="margin-left: 2rem;">123 Travel Tower, Bandra West<br>Mumbai, Maharashtra 400050</p>
                </div>
                <div style="margin-bottom: 2rem;">
                    <h3><i class="fas fa-phone" style="color: var(--primary); margin-right: 0.5rem;"></i> Call Us</h3>
                    <p style="margin-left: 2rem;">+91 98765 43210<br>Mon-Sat, 9AM to 7PM</p>
                </div>
                <div>
                    <h3><i class="fas fa-envelope" style="color: var(--primary); margin-right: 0.5rem;"></i> Email Us</h3>
                    <p style="margin-left: 2rem;">help@travelbooking.com<br>Support 24/7</p>
                </div>

                <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--gray-200);">
                    <h3>Follow Us</h3>
                    <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                        <a href="#" style="font-size: 1.5rem; color: var(--primary);"><i class="fab fa-facebook"></i></a>
                        <a href="#" style="font-size: 1.5rem; color: var(--primary);"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="font-size: 1.5rem; color: var(--primary);"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="font-size: 1.5rem; color: var(--primary);"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div style="background: var(--gray-200); border-radius: 1.5rem; overflow: hidden; min-height: 400px;">
                 <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3771.4239857945763!2d72.83350997505105!3d19.04505298215309!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c91fa585c571%3A0x6bba6632c0215b49!2sBandra%20West%2C%20Mumbai%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1701934567890!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</body>
</html>
