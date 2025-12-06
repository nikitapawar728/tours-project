<?php
session_start();
require_once 'db.php';

if (!isset($_GET['ref'])) {
    header("Location: index.php");
    exit;
}

$ref = $_GET['ref'];
$stmt = $conn->prepare("SELECT b.*, p.title, p.destination, p.duration_days, u.name as user_name, u.email as user_email FROM bookings b JOIN packages p ON b.package_id = p.id JOIN users u ON b.user_id = u.id WHERE b.booking_reference = ?");
$stmt->bind_param("s", $ref);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    echo "Booking not found.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed - <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .ticket {
            background: white;
            border-radius: 1rem;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid var(--gray-200);
        }
        .ticket-header {
            background: var(--primary);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .ticket-body {
            padding: 2rem;
        }
        .ticket-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px dashed var(--gray-300);
        }
        .ticket-label {
            font-size: 0.875rem;
            color: var(--gray-500);
            margin-bottom: 0.25rem;
        }
        .ticket-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-900);
        }
    </style>
</head>
<body>
    <div class="container" style="padding: 4rem 1rem;">
        <div style="text-align: center; margin-bottom: 3rem;">
            <div style="width: 80px; height: 80px; background: var(--success); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; color: white; font-size: 2.5rem;">
                <i class="fas fa-check"></i>
            </div>
            <h1 style="color: var(--success);">Booking Confirmed!</h1>
            <p style="font-size: 1.1rem;">Thank you for your booking. Your e-ticket is ready.</p>
        </div>

        <div class="ticket">
            <div class="ticket-header">
                <h2><?php echo SITE_NAME; ?> E-Ticket</h2>
                <div style="opacity: 0.9; margin-top: 0.5rem;">Ref: <?php echo $booking['booking_reference']; ?></div>
            </div>
            <div class="ticket-body">
                <div class="ticket-row">
                    <div>
                        <div class="ticket-label">Tour Package</div>
                        <div class="ticket-value"><?php echo htmlspecialchars($booking['title']); ?></div>
                    </div>
                    <div>
                        <div class="ticket-label">Destination</div>
                        <div class="ticket-value"><?php echo htmlspecialchars($booking['destination']); ?></div>
                    </div>
                </div>
                <div class="ticket-row">
                    <div>
                        <div class="ticket-label">Lead Traveler</div>
                        <div class="ticket-value"><?php echo htmlspecialchars($booking['user_name']); ?></div>
                    </div>
                    <div>
                        <div class="ticket-label">Travel Date</div>
                        <div class="ticket-value"><?php echo date('d M Y', strtotime($booking['travel_date'])); ?></div>
                    </div>
                </div>
                <div class="ticket-row">
                    <div>
                        <div class="ticket-label">Duration</div>
                        <div class="ticket-value"><?php echo $booking['duration_days']; ?> Days</div>
                    </div>
                    <div>
                        <div class="ticket-label">Travelers</div>
                        <div class="ticket-value"><?php echo $booking['travelers']; ?> Person(s)</div>
                    </div>
                </div>
                <div class="ticket-row" style="border-bottom: none; margin-bottom: 0; padding-bottom: 0;">
                    <div>
                        <div class="ticket-label">Payment Status</div>
                        <div class="ticket-value" style="color: var(--success); text-transform: uppercase;">
                            <?php echo $booking['payment_status']; ?>
                        </div>
                    </div>
                    <div>
                        <div class="ticket-label">Total Amount</div>
                        <div class="ticket-value" style="font-size: 1.5rem; color: var(--primary);">₹<?php echo number_format($booking['total_amount']); ?></div>
                    </div>
                </div>
            </div>
            <div style="background: var(--gray-50); padding: 1.5rem; text-align: center; border-top: 1px solid var(--gray-200);">
                <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Print Ticket</button>
                <a href="dashboard.php" class="btn btn-outline" style="margin-left: 1rem;">Go to Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>
