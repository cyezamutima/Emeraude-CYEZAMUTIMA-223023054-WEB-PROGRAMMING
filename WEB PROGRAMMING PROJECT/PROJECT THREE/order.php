<?php
include 'includes/db_config.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['fullName']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $menu_item = trim($_POST['menu']);
    $address = trim($_POST['address']);
    $order_date = trim($_POST['date']);

    // Validation
    if (empty($full_name) || empty($email) || empty($phone) || empty($menu_item) || empty($address) || empty($order_date)) {
        $error = 'Please fill in all required fields';
    } else {
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;

        $sql = "INSERT INTO orders (user_id, full_name, email, phone, menu_item, address, order_date, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssss", $user_id, $full_name, $email, $phone, $menu_item, $address, $order_date);

        if ($stmt->execute()) {
            $success = true;
        } else {
            $error = 'Failed to place order. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order - Luxury Hotel Restaurant</title>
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
                <li><a href="order.php" class="active">Order</a></li>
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
            <h2>Place Your Order</h2>
            <p class="content-text">
                Fill out the form below to order your favorite dishes. Our team will prepare and deliver your order promptly.
            </p>

            <div id="alertContainer"></div>

            <?php if ($success): ?>
                <div class="success-message">
                    <strong>✓ Order Placed Successfully!</strong><br>
                    Thank you for your order. We will prepare and deliver it on the specified date.
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php">View your orders</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="" onsubmit="return validateOrderForm()">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="fullName">Full Name *</label>
                        <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" oninput="formatPhoneNumber(this)" required>
                    </div>

                    <div class="form-group">
                        <label for="menu">Select Menu Item *</label>
                        <select id="menu" name="menu" required>
                            <option value="">Choose an item...</option>
                            <optgroup label="Fish & Seafood">
                                <option value="Grilled Salmon - $52">Grilled Salmon - $52</option>
                                <option value="Grilled Fish - $45">Grilled Fish - $45</option>
                                <option value="Shrimp Scampi - $48">Shrimp Scampi - $48</option>
                                <option value="Lobster Tail - $65">Lobster Tail - $65</option>
                            </optgroup>
                            <optgroup label="Premium Meat">
                                <option value="Filet Mignon - $58">Filet Mignon - $58</option>
                                <option value="Ribeye Steak - $54">Ribeye Steak - $54</option>
                                <option value="Lamb Chops - $52">Lamb Chops - $52</option>
                                <option value="Chicken Piccata - $38">Chicken Piccata - $38</option>
                            </optgroup>
                            <optgroup label="Vegetarian">
                                <option value="Risotto al Tartufo - $35">Risotto al Tartufo - $35</option>
                                <option value="Eggplant Parmesan - $28">Eggplant Parmesan - $28</option>
                                <option value="Mushroom Pasta - $32">Mushroom Pasta - $32</option>
                            </optgroup>
                            <optgroup label="Premium Drinks">
                                <option value="Red Wine - $18-45">Red Wine - $18-45</option>
                                <option value="Champagne - $35-65">Champagne - $35-65</option>
                                <option value="Craft Cocktails - $12-16">Craft Cocktails - $12-16</option>
                            </optgroup>
                            <optgroup label="Fresh Juices">
                                <option value="Fresh Orange Juice - $6">Fresh Orange Juice - $6</option>
                                <option value="Fresh Mango Juice - $7">Fresh Mango Juice - $7</option>
                                <option value="Green Detox Juice - $8">Green Detox Juice - $8</option>
                            </optgroup>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="address">Delivery Address *</label>
                    <input type="text" id="address" name="address" placeholder="Enter your full delivery address" required>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="date">Delivery Date *</label>
                        <input type="date" id="date" name="date" required>
                    </div>
                </div>

                <button type="submit" class="form-button">Place Order</button>
            </form>

       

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
