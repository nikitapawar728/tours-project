<?php
session_start();
// Fix path to db.php since we are in admin subfolder
require_once '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Stats
$bookings_count = $conn->query("SELECT COUNT(*) as c FROM bookings")->fetch_assoc()['c'];
$users_count = $conn->query("SELECT COUNT(*) as c FROM users WHERE role = 'user'")->fetch_assoc()['c'];
$revenue = $conn->query("SELECT SUM(total_amount) as s FROM bookings WHERE booking_status = 'confirmed'")->fetch_assoc()['s'];
$packages_count = $conn->query("SELECT COUNT(*) as c FROM packages")->fetch_assoc()['c'];

// Recent Bookings
$recent_bookings = $conn->query("SELECT b.*, u.name as user_name, p.title as package_title FROM bookings b JOIN users u ON b.user_id = u.id JOIN packages p ON b.package_id = p.id ORDER BY b.created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TravelBooking Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root { --primary: #2563eb; --dark: #1e293b; --light: #f1f5f9; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--light); display: flex; min-height: 100vh; }
        
        .sidebar { width: 250px; background: var(--dark); color: white; padding: 2rem; position: fixed; height: 100%; top: 0; left: 0; }
        .sidebar-brand { font-size: 1.5rem; font-weight: 700; color: white; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 2rem; }
        .nav-link { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; color: #94a3b8; text-decoration: none; border-radius: 0.5rem; margin-bottom: 0.5rem; transition: all 0.3s; }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.1); color: white; }
        
        .main-content { margin-left: 250px; flex: 1; padding: 2rem; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .stat-card { background: white; padding: 1.5rem; border-radius: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .stat-value { font-size: 2rem; font-weight: 700; color: var(--dark); margin: 0.5rem 0; }
        .stat-label { color: #64748b; font-size: 0.875rem; }
        
        .table-container { background: white; padding: 1.5rem; border-radius: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 1rem; border-bottom: 1px solid #e2e8f0; }
        th { color: #64748b; font-weight: 600; font-size: 0.875rem; }
        .badge { padding: 0.25rem 0.5rem; border-radius: 1rem; font-size: 0.75rem; font-weight: 600; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-pending { background: #fef9c3; color: #854d0e; }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-plane"></i> TB Admin
        </div>
        <nav>
            <a href="index.php" class="nav-link active"><i class="fas fa-home"></i> Dashboard</a>
            <a href="bookings.php" class="nav-link"><i class="fas fa-bookmark"></i> Bookings</a>
            <a href="packages.php" class="nav-link"><i class="fas fa-box"></i> Packages</a>
            <a href="users.php" class="nav-link"><i class="fas fa-users"></i> Users</a>
            <a href="custom-trips.php" class="nav-link"><i class="fas fa-envelope"></i> Inquiries</a>
            <div style="margin-top: 2rem; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.1);">
                <a href="../index.php" class="nav-link" target="_blank"><i class="fas fa-external-link-alt"></i> View Website</a>
                <a href="../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </nav>
    </aside>

    <main class="main-content">
        <div style="margin-bottom: 2rem;">
            <h1>Dashboard Overview</h1>
            <p style="color: #64748b;">Welcome back, Admin</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="color: #2563eb;"><i class="fas fa-shopping-cart fa-lg"></i></div>
                <div class="stat-value"><?php echo $bookings_count; ?></div>
                <div class="stat-label">Total Bookings</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="color: #10b981;"><i class="fas fa-rupee-sign fa-lg"></i></div>
                <div class="stat-value">₹<?php echo number_format($revenue ?? 0); ?></div>
                <div class="stat-label">Total Revenue</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="color: #f59e0b;"><i class="fas fa-users fa-lg"></i></div>
                <div class="stat-value"><?php echo $users_count; ?></div>
                <div class="stat-label">Active Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="color: #6366f1;"><i class="fas fa-box-open fa-lg"></i></div>
                <div class="stat-value"><?php echo $packages_count; ?></div>
                <div class="stat-label">Tour Packages</div>
            </div>
        </div>

        <div class="table-container">
            <h3 style="margin-bottom: 1.5rem;">Recent Bookings</h3>
            <table>
                <thead>
                    <tr>
                        <th>Ref</th>
                        <th>User</th>
                        <th>Package</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $recent_bookings->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo substr($row['booking_reference'], -6); ?></td>
                        <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                        <td><?php echo htmlspecialchars(substr($row['package_title'], 0, 30)); ?>...</td>
                        <td><?php echo date('d M', strtotime($row['created_at'])); ?></td>
                        <td>₹<?php echo number_format($row['total_amount']); ?></td>
                        <td>
                            <span class="badge <?php echo $row['booking_status'] == 'confirmed' ? 'badge-success' : 'badge-pending'; ?>">
                                <?php echo ucfirst($row['booking_status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="#" style="color: #2563eb;">View</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
