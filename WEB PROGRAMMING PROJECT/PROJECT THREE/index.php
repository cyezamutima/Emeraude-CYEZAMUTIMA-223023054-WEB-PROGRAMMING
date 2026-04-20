<?php
include 'includes/db_config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Luxury Hotel Restaurant</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="header-content">
            <a href="index.php" class="logo">🍽️ Luxury Hotel</a>
            <ul class="nav">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="order.php">Order</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
            <div class="user-menu">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="cta-button">Dashboard</a>
                    <a href="logout.php" class="cta-button" style="background-color: #ff6b6b;">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="cta-button">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="hero">
        <h1>Welcome to Luxury Hotel Restaurant</h1>
        <p>Experience Fine Dining at Its Best</p>
        <a href="order.php" class="cta-button">Order Now</a>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Introduction Section -->
        <div class="section">
            <h2>Our Excellence</h2>
            <p class="content-text">
                Welcome to Luxury Hotel Restaurant, where culinary excellence meets elegant ambiance. 
                Our award-winning chefs craft exquisite dishes using the finest ingredients sourced from 
                around the world. We are committed to providing an unforgettable dining experience with 
                exceptional service and attention to detail.
            </p>

        
        <!-- Featured Items Section -->
        

            <div style="text-align: center; margin-top: 30px;">
                <a href="menu.php" class="cta-button">View Full Menu</a>
                <a href="gallery.php" class="cta-button" style="margin-left: 15px;">View Gallery</a>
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
                <p>Phone: +(250) 7846777888  | Email: cyezamutima7@gmail.com</p>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
