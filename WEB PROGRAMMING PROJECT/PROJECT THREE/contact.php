<?php
include 'includes/db_config.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['contactName']);
    $email = trim($_POST['contactEmail']);
    $phone = trim($_POST['contactPhone']);
    $location = trim($_POST['location']);
    $message = trim($_POST['message']);

    // Validation
    if (empty($full_name) || empty($email) || empty($phone) || empty($location) || empty($message)) {
        $error = 'Please fill in all required fields';
    } else {
        $sql = "INSERT INTO messages (full_name, email, phone, location, message) 
                VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $full_name, $email, $phone, $location, $message);

        if ($stmt->execute()) {
            $success = true;
        } else {
            $error = 'Failed to send message. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Luxury Hotel Restaurant</title>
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
                <li><a href="contact.php" class="active">Contact</a></li>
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
            <h2>Contact Us</h2>
            <p class="content-text">
                Have a question or feedback? We'd love to hear from you! Fill out the form below 
                and we'll get back to you as soon as possible.
            </p>

            <div id="alertContainer"></div>

            <?php if ($success): ?>
                <div class="success-message">
                    <strong>✓ Message Sent Successfully!</strong><br>
                    Thank you for contacting us. We will respond to your message shortly.
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="" onsubmit="return validateContactForm()">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="contactName">Full Name *</label>
                        <input type="text" id="contactName" name="contactName" placeholder="Enter your full name" required>
                    </div>

                    <div class="form-group">
                        <label for="contactEmail">Email Address *</label>
                        <input type="email" id="contactEmail" name="contactEmail" placeholder="Enter your email" required>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="contactPhone">Phone Number *</label>
                        <input type="tel" id="contactPhone" name="contactPhone" placeholder="Enter your phone number" oninput="formatPhoneNumber(this)" required>
                    </div>

                    <div class="form-group">
                        <label for="location">Location *</label>
                        <input type="text" id="location" name="location" placeholder="Enter your city/location" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" placeholder="Write your message here..." required></textarea>
                </div>

                <button type="submit" class="form-button">Send Message</button>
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
