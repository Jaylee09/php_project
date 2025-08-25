<?php
session_start();
include 'config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// Get all bookings
$bookings_sql = "SELECT b.*, s.name as service_name, s.price 
                 FROM bookings b 
                 JOIN services s ON b.service_id = s.id 
                 ORDER BY b.booking_date DESC, b.booking_time DESC";
$bookings_result = $conn->query($bookings_sql);

// Get statistics
$stats_sql = "SELECT 
               COUNT(*) as total_bookings,
               SUM(s.price) as total_revenue,
               AVG(s.price) as avg_booking_value
               FROM bookings b
               JOIN services s ON b.service_id = s.id";
$stats_result = $conn->query($stats_sql);
$stats = $stats_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Serenity Spa</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .dashboard-header {
            background: var(--dark);
            color: white;
            padding: 20px 0;
        }
        
        .dashboard-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .dashboard-nav ul {
            display: flex;
            list-style: none;
        }
        
        .dashboard-nav ul li {
            margin-left: 20px;
        }
        
        .dashboard-nav ul li a {
            color: white;
            text-decoration: none;
        }
        
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            text-align: center;
        }
        
        .stat-card h3 {
            margin-bottom: 10px;
            color: var(--dark);
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: var(--accent);
        }
        
        .bookings-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border-radius: 10px;
            overflow: hidden;
        }
        
        .bookings-table th, .bookings-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .bookings-table th {
            background: var(--primary);
            color: white;
        }
        
        .bookings-table tr:hover {
            background: #f9f9f9;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        
        .btn-sm {
            padding: 5px 10px;
            font-size: 14px;
        }
        
        .btn-edit {
            background: #4CAF50;
        }
        
        .btn-delete {
            background: #f44336;
        }
    </style>
</head>
<body>
    <header class="dashboard-header">
        <div class="container dashboard-nav">
            <div class="logo">Chill'n Rest & Relax<span>Spa</span> Admin</div>
            <nav>
                <ul>
                    <li><a href="index.php">View Site</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <h2 class="section-title">Admin Dashboard</h2>
        
        <div class="stats-cards">
            <div class="stat-card">
                <h3>Total Bookings</h3>
                <div class="stat-number"><?php echo $stats['total_bookings']; ?></div>
            </div>
            
            <div class="stat-card">
                <h3>Total Revenue</h3>
                <div class="stat-number">?<?php echo number_format($stats['total_revenue'], 2); ?></div>
            </div>
            
            <div class="stat-card">
                <h3>Average Booking Value</h3>
                <div class="stat-number"><?php echo number_format($stats['avg_booking_value'], 2); ?></div>
            </div>
        </div>
        
        <h3 class="section-title">All Bookings</h3>
        
        <?php if ($bookings_result->num_rows > 0): ?>
        <table class="bookings-table">
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Customer Name</th>
                    <th>Service</th>
                    <th>Date & Time</th>
                    <th>Price</th>
                    <th>Contact Info</th>
                    <th>Health Promotion</th>
                    <th>Health Concerns</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($booking = $bookings_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $booking['id']; ?></td>
                    <td><?php echo $booking['fullname']; ?></td>
                    <td><?php echo $booking['service_name']; ?></td>
                    <td><?php echo date('M j, Y', strtotime($booking['booking_date'])); ?> at <?php echo date('g:i A', strtotime($booking['booking_time'])); ?></td>
                    <td>?<?php echo number_format($booking['price'], 2); ?></td>
                    <td>
                        <?php echo $booking['email']; ?><br>
                        <?php echo $booking['phone']; ?>
                    </td>
                    <td><?php echo $booking['health_promo'] ? 'Yes' : 'No'; ?></td>
                    <td><?php echo $booking['health_concerns'] ? $booking['health_concerns'] : 'None'; ?></td>
                    <td class="action-buttons">
                        <a href="delete_booking.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-delete" onclick="return confirm('Are you sure you want to delete this booking?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="alert alert-info">No bookings found.</div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php $conn->close(); ?>