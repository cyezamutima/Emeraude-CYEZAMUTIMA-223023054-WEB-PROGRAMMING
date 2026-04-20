<?php
include 'includes/db_config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Luxury Hotel Restaurant</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="header-content">
            <a href="index.php" class="logo">🍽️ Luxury Hotel</a>
            <ul class="nav">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php" class="active">About</a></li>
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

    <!-- Main Content -->
    <div class="container">
        <div class="section">
            <h2>About Luxury Hotel Restaurant</h2>

            <h3>Our Story</h3>
            <p class="content-text">
                Founded in 1995, Luxury Hotel Restaurant has been a beacon of culinary excellence 
                for over two decades. What started as a small neighborhood eatery has transformed 
                into one of the most prestigious dining establishments in the region. Our commitment 
                to quality, innovation, and customer satisfaction remains unwavering.
            </p>

           

            <div style="text-align: center; margin-top: 30px;">
                <a href="menu.php" class="cta-button">View Menu</a>
                <a href="order.php" class="cta-button" style="margin-left: 15px;">Order Now</a>
                <a href="contact.php" class="cta-button" style="margin-left: 15px;">Contact Us</a>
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
