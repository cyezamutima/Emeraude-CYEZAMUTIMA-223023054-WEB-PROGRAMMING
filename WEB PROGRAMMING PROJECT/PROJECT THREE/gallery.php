<?php
include 'includes/db_config.php';

// Gallery items with image information
$gallery_items = array(
    array('id' => 1, 'name' => 'Grilled Salmon', 'image' => 'Grilled salomon.jpg'),
    array('id' => 2, 'name' => 'Shrimp Scampi', 'image' => 'shrimp scrampi.jpg'),
    array('id' => 3, 'name' => 'Grilled Fish', 'image' => 'grilled fish.jpg'),
    array('id' => 4, 'name' => 'Mixed Seafood Platter', 'image' => 'mixed sea food platter.avif'),
    array('id' => 5, 'name' => 'Grilled Lobster Tail', 'image' => 'griled lobster tail.jpg')
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery - Luxury Hotel Restaurant</title>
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
                <li><a href="gallery.php" class="active">Gallery</a></li>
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
            <h2>Gallery</h2>
            <p class="content-text">
                Browse through our stunning collection of culinary masterpieces. 
                Click on any image to order your favorite dish!
            </p>

            <div class="gallery">
                <!-- Gallery Item 1: Grilled Salmon -->
                <a href="order.php" class="gallery-item" onclick="return scrollToMenu('Grilled Salmon')">
                    <img src="PHOTOS/Grilled salomon.jpg" alt="Grilled Salmon" style="width: 100%; height: 300px; object-fit: cover;">
                    <div class="gallery-overlay">
                        <div class="gallery-text">Click to Order Grilled Salmon</div>
                    </div>
                </a>

                <!-- Gallery Item 2: Shrimp Scampi -->
                <a href="order.php" class="gallery-item" onclick="return scrollToMenu('Shrimp Scampi')">
                    <img src="PHOTOS/shrimp scrampi.jpg" alt="Shrimp Scampi" style="width: 100%; height: 300px; object-fit: cover;">
                    <div class="gallery-overlay">
                        <div class="gallery-text">Click to Order Shrimp Scampi</div>
                    </div>
                </a>

                <!-- Gallery Item 3: Grilled Fish -->
                <a href="order.php" class="gallery-item" onclick="return scrollToMenu('Grilled Fish')">
                    <img src="PHOTOS/grilled fish.jpg" alt="Grilled Fish" style="width: 100%; height: 300px; object-fit: cover;">
                    <div class="gallery-overlay">
                        <div class="gallery-text">Click to Order Grilled Fish</div>
                    </div>
                </a>

                <!-- Gallery Item 4: Mixed Seafood Platter -->
                <a href="order.php" class="gallery-item" onclick="return scrollToMenu('Seafood')">
                    <img src="PHOTOS/mixed sea food platter.avif" alt="Mixed Seafood Platter" style="width: 100%; height: 300px; object-fit: cover;">
                    <div class="gallery-overlay">
                        <div class="gallery-text">Click to Order Seafood Platter</div>
                    </div>
                </a>

                <!-- Gallery Item 5: Grilled Lobster Tail -->
                <a href="order.php" class="gallery-item" onclick="return scrollToMenu('Lobster')">
                    <img src="PHOTOS/griled lobster tail.jpg" alt="Grilled Lobster Tail" style="width: 100%; height: 300px; object-fit: cover;">
                    <div class="gallery-overlay">
                        <div class="gallery-text">Click to Order Grilled Lobster Tail</div>
                    </div>
                </a>

                        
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
                <p>Phone: +1 (555) 123-4567 | Email: info@luxuryhotel.com</p>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
    <script>
        function scrollToMenu(itemName) {
            // Navigate to order page
            window.location.href = 'order.php';
            return false;
        }
    </script>
</body>
</html>
