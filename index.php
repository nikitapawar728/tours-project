<?php
session_start();
require_once 'db.php';

// Fetch featured packages
$featured_query = "SELECT * FROM packages WHERE status = 'active' AND featured = TRUE LIMIT 6";
$featured_result = $conn->query($featured_query);

// Fetch all active packages for search
$all_packages_query = "SELECT * FROM packages WHERE status = 'active' ORDER BY created_at DESC";
$all_packages_result = $conn->query($all_packages_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Discover Your Next Adventure</title>
    <meta name="description" content="Book amazing tour packages for honeymoon, adventure, family trips and more. Best prices guaranteed!">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Custom CSS -->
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
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="packages.php">Packages</a></li>
                <li><a href="custom-trip.php">Custom Trip</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
            
            <div class="navbar-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn btn-sm btn-outline">
                        <i class="fas fa-user"></i> Dashboard
                    </a>
                    <a href="logout.php" class="btn btn-sm btn-primary">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-sm btn-outline">Login</a>
                    <a href="register.php" class="btn btn-sm btn-primary">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Discover Your Next Adventure</h1>
            <p>Explore amazing destinations with our curated tour packages. From romantic honeymoons to thrilling adventures!</p>
            
            <!-- Search Box -->
            <div class="search-box">
                <div class="search-field">
                    <label><i class="fas fa-map-marker-alt"></i> Destination</label>
                    <input type="text" id="searchDestination" placeholder="Where do you want to go?">
                </div>
                <div class="search-field">
                    <label><i class="fas fa-calendar"></i> Travel Date</label>
                    <input type="date" id="searchDate">
                </div>
                <div class="search-field">
                    <label><i class="fas fa-users"></i> Travelers</label>
                    <select id="searchTravelers">
                        <option value="1">1 Person</option>
                        <option value="2" selected>2 People</option>
                        <option value="3">3 People</option>
                        <option value="4">4 People</option>
                        <option value="5+">5+ People</option>
                    </select>
                </div>
                <button class="btn btn-primary btn-lg" onclick="searchPackages()">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="section bg-white">
        <div class="container">
            <div class="section-header">
                <h2>Browse by <span class="text-primary">Category</span></h2>
                <p>Find the perfect trip for your travel style</p>
            </div>
            
            <div class="packages-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                <a href="packages.php?category=honeymoon" class="category-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); padding: 2rem; border-radius: 1rem; text-align: center; color: white; transition: transform 0.3s;">
                    <i class="fas fa-heart" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <h3 style="color: white;">Honeymoon</h3>
                </a>
                <a href="packages.php?category=adventure" class="category-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); padding: 2rem; border-radius: 1rem; text-align: center; color: white; transition: transform 0.3s;">
                    <i class="fas fa-mountain" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <h3 style="color: white;">Adventure</h3>
                </a>
                <a href="packages.php?category=family" class="category-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); padding: 2rem; border-radius: 1rem; text-align: center; color: white; transition: transform 0.3s;">
                    <i class="fas fa-users" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <h3 style="color: white;">Family</h3>
                </a>
                <a href="packages.php?category=luxury" class="category-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); padding: 2rem; border-radius: 1rem; text-align: center; color: white; transition: transform 0.3s;">
                    <i class="fas fa-gem" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <h3 style="color: white;">Luxury</h3>
                </a>
                <a href="packages.php?category=international" class="category-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 2rem; border-radius: 1rem; text-align: center; color: white; transition: transform 0.3s;">
                    <i class="fas fa-globe" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                    <h3 style="color: white;">International</h3>
                </a>
            </div>
        </div>
    </section>

    <!-- Featured Packages -->
    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2>Featured <span class="text-primary">Tour Packages</span></h2>
                <p>Handpicked destinations just for you</p>
            </div>
            
            <div class="packages-grid">
                <?php while ($package = $featured_result->fetch_assoc()): ?>
                    <div class="package-card" onclick="window.location.href='package-detail.php?id=<?php echo $package['id']; ?>'">
                        <div class="package-image">
                            <img src="<?php echo $package['featured_image']; ?>" alt="<?php echo htmlspecialchars($package['title']); ?>">
                            <?php if ($package['original_price'] > $package['price']): ?>
                                <?php $discount = round((($package['original_price'] - $package['price']) / $package['original_price']) * 100); ?>
                                <div class="package-badge"><?php echo $discount; ?>% OFF</div>
                            <?php endif; ?>
                            <div class="package-category"><?php echo ucfirst($package['category']); ?></div>
                        </div>
                        <div class="package-content">
                            <h3 class="package-title"><?php echo htmlspecialchars($package['title']); ?></h3>
                            <div class="package-meta">
                                <span><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($package['destination']); ?></span>
                                <span><i class="fas fa-clock"></i> <?php echo $package['duration_days']; ?>D/<?php echo $package['duration_nights']; ?>N</span>
                                <span><i class="fas fa-star" style="color: #f59e0b;"></i> <?php echo $package['rating']; ?></span>
                            </div>
                            <p class="package-description"><?php echo htmlspecialchars(substr($package['short_description'], 0, 100)); ?>...</p>
                            <div class="package-footer">
                                <div class="package-price">
                                    <?php if ($package['original_price'] > $package['price']): ?>
                                        <span class="price-original">₹<?php echo number_format($package['original_price']); ?></span>
                                    <?php endif; ?>
                                    <span class="price-current">₹<?php echo number_format($package['price']); ?> <small>/person</small></span>
                                </div>
                                <button class="btn btn-primary">View Details</button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
            
            <div class="text-center mt-2">
                <a href="packages.php" class="btn btn-outline btn-lg">View All Packages</a>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="section bg-white">
        <div class="container">
            <div class="section-header">
                <h2>Why Choose <span class="text-primary">Us</span></h2>
                <p>We make your travel dreams come true</p>
            </div>
            
            <div class="packages-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
                <div style="text-align: center; padding: 2rem;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: white; font-size: 2rem;">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4>100% Secure</h4>
                    <p>Safe and secure payment gateway</p>
                </div>
                <div style="text-align: center; padding: 2rem;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #f093fb, #f5576c); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: white; font-size: 2rem;">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h4>Best Prices</h4>
                    <p>Guaranteed lowest prices</p>
                </div>
                <div style="text-align: center; padding: 2rem;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #4facfe, #00f2fe); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: white; font-size: 2rem;">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h4>24/7 Support</h4>
                    <p>Always here to help you</p>
                </div>
                <div style="text-align: center; padding: 2rem;">
                    <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #43e97b, #38f9d7); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: white; font-size: 2rem;">
                        <i class="fas fa-undo"></i>
                    </div>
                    <h4>Easy Cancellation</h4>
                    <p>Hassle-free cancellation policy</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <h3><?php echo SITE_NAME; ?></h3>
                    <p>Your trusted travel partner for unforgettable experiences. Book with confidence and explore the world!</p>
                    <div style="margin-top: 1rem;">
                        <a href="#" style="color: white; font-size: 1.5rem; margin-right: 1rem;"><i class="fab fa-facebook"></i></a>
                        <a href="#" style="color: white; font-size: 1.5rem; margin-right: 1rem;"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="color: white; font-size: 1.5rem; margin-right: 1rem;"><i class="fab fa-twitter"></i></a>
                        <a href="https://wa.me/<?php echo str_replace('+', '', WHATSAPP_NUMBER); ?>" style="color: white; font-size: 1.5rem;"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="packages.php">Tour Packages</a></li>
                        <li><a href="custom-trip.php">Custom Trip</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Categories</h4>
                    <ul>
                        <li><a href="packages.php?category=honeymoon">Honeymoon</a></li>
                        <li><a href="packages.php?category=adventure">Adventure</a></li>
                        <li><a href="packages.php?category=family">Family</a></li>
                        <li><a href="packages.php?category=luxury">Luxury</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Contact</h4>
                    <ul>
                        <li><i class="fas fa-envelope"></i> <?php echo ADMIN_EMAIL; ?></li>
                        <li><i class="fas fa-phone"></i> <?php echo WHATSAPP_NUMBER; ?></li>
                        <li><i class="fas fa-map-marker-alt"></i> Mumbai, India</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        function searchPackages() {
            const destination = document.getElementById('searchDestination').value;
            const date = document.getElementById('searchDate').value;
            const travelers = document.getElementById('searchTravelers').value;
            
            let url = 'packages.php?';
            if (destination) url += 'search=' + encodeURIComponent(destination);
            if (date) url += '&date=' + date;
            if (travelers) url += '&travelers=' + travelers;
            
            window.location.href = url;
        }
        
        // Allow Enter key to search
        document.getElementById('searchDestination').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') searchPackages();
        });
    </script>
</body>
</html>
