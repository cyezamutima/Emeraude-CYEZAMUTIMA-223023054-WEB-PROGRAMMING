<?php
include 'includes/db_config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Luxury Hotel Restaurant</title>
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
                <li><a href="menu.php" class="active">Menu</a></li>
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
            <h2>Our Menu</h2>
            <p class="content-text">
                Explore our carefully curated selection of premium dishes, prepared by our renowned chefs 
                using the finest ingredients from around the world.
            </p>

            <!-- Fish & Seafood Section -->
            <h3>🐟 Fish & Seafood</h3>
            <table class="menu-table">
                <thead>
                    <tr>
                        <th>Dish Name</th>
                        <th>Description</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Grilled Salmon</strong></td>
                        <td>Premium Norwegian salmon with butter and herbs</td>
                        <td class="price">$52</td>
                    </tr>
                    <tr>
                        <td><strong>Grilled Fish</strong></td>
                        <td>Fresh sea fish with lemon and olive oil</td>
                        <td class="price">$45</td>
                    </tr>
                    <tr>
                        <td><strong>Shrimp Scampi</strong></td>
                        <td>Succulent shrimp in garlic white wine sauce</td>
                        <td class="price">$48</td>
                    </tr>
                    <tr>
                        <td><strong>Lobster Tail</strong></td>
                        <td>Tender lobster tail with garlic butter</td>
                        <td class="price">$65</td>
                    </tr>
                    <tr>
                        <td><strong>Mixed Seafood Platter</strong></td>
                        <td>Salmon, shrimp, and white fish selection</td>
                        <td class="price">$68</td>
                    </tr>
                </tbody>
            </table>

            
          

            <div style="text-align: center; margin-top: 30px;">
                <a href="order.php" class="cta-button">Order Now</a>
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
