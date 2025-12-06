<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$packages = $conn->query("SELECT * FROM packages ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Packages - Admin</title>
    <!-- Same CSS as Dashboard -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root { --primary: #2563eb; --dark: #1e293b; --light: #f1f5f9; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--light); display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: var(--dark); color: white; padding: 2rem; position: fixed; height: 100%; top: 0; left: 0; }
        .nav-link { display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem; color: #94a3b8; text-decoration: none; border-radius: 0.5rem; margin-bottom: 0.5rem; }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.1); color: white; }
        .main-content { margin-left: 250px; flex: 1; padding: 2rem; }
        .table-container { background: white; padding: 1.5rem; border-radius: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 1rem; border-bottom: 1px solid #e2e8f0; }
        .btn { padding: 0.5rem 1rem; border-radius: 0.5rem; text-decoration: none; color: white; background: var(--primary); font-size: 0.875rem; }
        .action-link { margin-right: 0.5rem; color: #64748b; text-decoration: none; }
        .action-link:hover { color: var(--primary); }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div style="font-size: 1.5rem; font-weight: 700; color: white; margin-bottom: 2rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-plane"></i> TB Admin
        </div>
        <nav>
            <a href="index.php" class="nav-link"><i class="fas fa-home"></i> Dashboard</a>
            <a href="bookings.php" class="nav-link"><i class="fas fa-bookmark"></i> Bookings</a>
            <a href="packages.php" class="nav-link active"><i class="fas fa-box"></i> Packages</a>
            <a href="users.php" class="nav-link"><i class="fas fa-users"></i> Users</a>
            <a href="custom-trips.php" class="nav-link"><i class="fas fa-envelope"></i> Inquiries</a>
            <a href="../logout.php" class="nav-link" style="margin-top: 2rem;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1>Manage Packages</h1>
            <a href="add-package.php" class="btn"><i class="fas fa-plus"></i> Add New Package</a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Dest</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($pkg = $packages->fetch_assoc()): ?>
                    <tr>
                        <td><img src="<?php echo $pkg['featured_image']; ?>" width="50" height="50" style="object-fit: cover; border-radius: 4px;"></td>
                        <td><?php echo htmlspecialchars($pkg['title']); ?></td>
                        <td><?php echo htmlspecialchars($pkg['destination']); ?></td>
                        <td>₹<?php echo number_format($pkg['price']); ?></td>
                        <td>
                            <span style="padding: 2px 8px; border-radius: 10px; font-size: 12px; background: <?php echo $pkg['status']=='active'?'#dcfce7':'#fee2e2'; ?>; color: <?php echo $pkg['status']=='active'?'#166534':'#991b1b'; ?>">
                                <?php echo ucfirst($pkg['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="#" class="action-link"><i class="fas fa-edit"></i></a>
                            <a href="#" class="action-link" style="color: #ef4444;"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
