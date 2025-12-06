<?php
session_start();
require_once 'db.php';

// Build Query based on filters
$where = "WHERE status = 'active'";
$params = [];
$types = "";

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $where .= " AND (title LIKE ? OR destination LIKE ?)";
    $search = "%" . $_GET['search'] . "%";
    $params[] = $search;
    $params[] = $search;
    $types .= "ss";
}

if (isset($_GET['category']) && !empty($_GET['category'])) {
    $where .= " AND category = ?";
    $params[] = $_GET['category'];
    $types .= "s";
}

if (isset($_GET['destination']) && !empty($_GET['destination'])) {
    $where .= " AND destination = ?";
    $params[] = $_GET['destination'];
    $types .= "s";
}

if (isset($_GET['duration']) && !empty($_GET['duration'])) {
    if ($_GET['duration'] == 'short') {
        $where .= " AND duration_days <= 4";
    } elseif ($_GET['duration'] == 'medium') {
        $where .= " AND duration_days BETWEEN 5 AND 8";
    } elseif ($_GET['duration'] == 'long') {
        $where .= " AND duration_days > 8";
    }
}

// Sorting
$order = "ORDER BY created_at DESC";
if (isset($_GET['sort'])) {
    if ($_GET['sort'] == 'price_low') {
        $order = "ORDER BY price ASC";
    } elseif ($_GET['sort'] == 'price_high') {
        $order = "ORDER BY price DESC";
    } elseif ($_GET['sort'] == 'popular') {
        $order = "ORDER BY views DESC";
    }
}

$query = "SELECT * FROM packages $where $order";
$stmt = $conn->prepare($query);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Tour Packages - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .filters-sidebar {
            background: white;
            padding: 1.5rem;
            border-radius: 1rem;
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 100px;
        }
        .filter-group { margin-bottom: 1.5rem; }
        .filter-group label { display: block; font-weight: 600; margin-bottom: 0.5rem; color: var(--gray-800); }
        .filter-group select, .filter-group input { width: 100%; padding: 0.75rem; border: 1px solid var(--gray-200); border-radius: 0.5rem; }
    </style>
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
            <div class="navbar-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn btn-sm btn-outline"><i class="fas fa-user"></i> Dashboard</a>
                    <a href="logout.php" class="btn btn-sm btn-primary">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-sm btn-outline">Login</a>
                    <a href="register.php" class="btn btn-sm btn-primary">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 5rem 0 3rem; text-align: center; color: white;">
        <h1>Explore Our Packages</h1>
        <p>Find your perfect getaway from our curated list of destinations</p>
    </div>

    <!-- Main Content -->
    <section class="section">
        <div class="container">
            <div style="display: grid; grid-template-columns: 250px 1fr; gap: 2rem;">
                
                <!-- Sidebar Filters -->
                <aside>
                    <div class="filters-sidebar">
                        <h3>Filters</h3>
                        <form action="packages.php" method="GET">
                            
                            <!-- Search -->
                            <div class="filter-group">
                                <label>Search</label>
                                <input type="text" name="search" placeholder="Destination or keywords" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                            </div>

                            <!-- Category -->
                            <div class="filter-group">
                                <label>Category</label>
                                <select name="category">
                                    <option value="">All Categories</option>
                                    <option value="honeymoon" <?php echo (isset($_GET['category']) && $_GET['category'] == 'honeymoon') ? 'selected' : ''; ?>>Honeymoon</option>
                                    <option value="adventure" <?php echo (isset($_GET['category']) && $_GET['category'] == 'adventure') ? 'selected' : ''; ?>>Adventure</option>
                                    <option value="family" <?php echo (isset($_GET['category']) && $_GET['category'] == 'family') ? 'selected' : ''; ?>>Family</option>
                                    <option value="luxury" <?php echo (isset($_GET['category']) && $_GET['category'] == 'luxury') ? 'selected' : ''; ?>>Luxury</option>
                                    <option value="international" <?php echo (isset($_GET['category']) && $_GET['category'] == 'international') ? 'selected' : ''; ?>>International</option>
                                </select>
                            </div>

                            <!-- Duration -->
                            <div class="filter-group">
                                <label>Duration</label>
                                <select name="duration">
                                    <option value="">Any Duration</option>
                                    <option value="short" <?php echo (isset($_GET['duration']) && $_GET['duration'] == 'short') ? 'selected' : ''; ?>>Short (1-4 days)</option>
                                    <option value="medium" <?php echo (isset($_GET['duration']) && $_GET['duration'] == 'medium') ? 'selected' : ''; ?>>Medium (5-8 days)</option>
                                    <option value="long" <?php echo (isset($_GET['duration']) && $_GET['duration'] == 'long') ? 'selected' : ''; ?>>Long (9+ days)</option>
                                </select>
                            </div>

                            <!-- Sort -->
                            <div class="filter-group">
                                <label>Sort By</label>
                                <select name="sort">
                                    <option value="newest">Newest First</option>
                                    <option value="price_low" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'price_low') ? 'selected' : ''; ?>>Price: Low to High</option>
                                    <option value="price_high" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'price_high') ? 'selected' : ''; ?>>Price: High to Low</option>
                                    <option value="popular" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'popular') ? 'selected' : ''; ?>>Most Popular</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary" style="width: 100%">Apply Filters</button>
                            <?php if(!empty($_GET)): ?>
                                <a href="packages.php" class="btn btn-outline" style="width: 100%; margin-top: 0.5rem; text-align: center;">Clear Filters</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </aside>

                <!-- Results Grid -->
                <div>
                    <?php if ($result->num_rows > 0): ?>
                        <div class="packages-grid">
                            <?php while($package = $result->fetch_assoc()): ?>
                                <div class="package-card" onclick="window.location.href='package-detail.php?id=<?php echo $package['id']; ?>'">
                                    <div class="package-image">
                                        <img src="<?php echo $package['featured_image']; ?>" alt="<?php echo htmlspecialchars($package['title']); ?>">
                                        <?php if ($package['original_price'] > $package['price']): ?>
                                            <div class="package-badge"><?php echo round((($package['original_price'] - $package['price'])/$package['original_price'])*100); ?>% OFF</div>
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
                                                <?php if($package['original_price'] > $package['price']): ?>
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
                    <?php else: ?>
                        <div style="text-align: center; padding: 3rem; background: white; border-radius: 1rem;">
                            <i class="fas fa-search" style="font-size: 3rem; color: var(--gray-300); margin-bottom: 1rem;"></i>
                            <h3>No packages found</h3>
                            <p>Try adjusting your filters or search criteria.</p>
                            <a href="packages.php" class="btn btn-primary mt-1">View All Packages</a>
                        </div>
                    <?php endif; ?>
                </div>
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
