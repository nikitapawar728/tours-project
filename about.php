<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
                <li><a href="custom-trip.php">Custom Trip</a></li>
                <li><a href="about.php" class="active">About</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- Header -->
    <div style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); padding: 5rem 0; color: white; text-align: center;">
        <h1 style="color: white; margin-bottom: 1rem;">Our Story</h1>
        <p style="max-width: 600px; margin: 0 auto; opacity: 0.9;">We are passionate about creating unforgettable travel experiences for people around the world.</p>
    </div>

    <div class="container" style="margin-top: 50px; margin-bottom: 50px;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;">
            <div>
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800" style="border-radius: 1.5rem; width: 100%; box-shadow: var(--shadow-xl);">
            </div>
            <div>
                <h2 style="margin-bottom: 1.5rem;">Who We Are</h2>
                <p>Founded in 2023, <?php echo SITE_NAME; ?> began with a simple mission: to make travel accessible, easy, and unforgettable for everyone. What started as a small local agency has grown into a trusted travel partner for thousands of happy explorers.</p>
                <p>We believe that travel is not just about visiting new places, but about the experiences that shape us, the cultures we encounter, and the memories we create.</p>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 2rem;">
                    <div>
                        <div style="font-size: 2.5rem; font-weight: 800; color: var(--primary);">500+</div>
                        <div style="color: var(--gray-600);">Destinations</div>
                    </div>
                    <div>
                        <div style="font-size: 2.5rem; font-weight: 800; color: var(--primary);">10k+</div>
                        <div style="color: var(--gray-600);">Happy Travelers</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
