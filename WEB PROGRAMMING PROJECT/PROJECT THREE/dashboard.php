<?php
include 'includes/db_config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Fetch user's orders
$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$orders = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Luxury Hotel Restaurant</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="header-content">
            <a href="index.php" class="logo">🍽️ Luxury Hotel</a>
            <ul class="nav">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="order.php">Order</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
            <div class="user-menu">
                <span>Welcome, <?php echo htmlspecialchars($user_name); ?></span>
                <a href="logout.php" class="cta-button">Logout</a>
            </div>
        </div>
    </div>

    <!-- Dashboard Content -->
    <div class="container">
        <div class="orders-container">
            <h2>My Orders</h2>
            
            <?php if (count($orders) > 0): ?>
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Menu Item</th>
                            <th>Delivery Address</th>
                            <th>Order Date</th>
                            <th>Status</th>
                            <th>Ordered On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>#<?php echo htmlspecialchars($order['id']); ?></td>
                                <td><?php echo htmlspecialchars($order['menu_item']); ?></td>
                                <td><?php echo htmlspecialchars($order['address']); ?></td>
                                <td><?php echo htmlspecialchars($order['order_date']); ?></td>
                                <td><?php echo htmlspecialchars($order['status']); ?></td>
                                <td><?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="info-message">
                    <p>You have not placed any orders yet. <a href="order.php">Place an order now</a></p>
                </div>
            <?php endif; ?>

            <div style="margin-top: 30px;">
                <a href="order.php" class="cta-button">Place New Order</a>
                <a href="logout.php" class="cta-button" style="background-color: #ff6b6b;">Logout</a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="footer-content">
            <div class="footer-links">
                <a href="index.php">Home</a>
                <a href="about.php">About Us</a>
                <a href="menu.php">Menu</a>
                <a href="gallery.php">Gallery</a>
                <a href="contact.php">Contact</a>
            </div>
            <div class="footer-text">
                <p>&copy; 2026 Luxury Hotel Restaurant. All Rights Reserved.</p>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
