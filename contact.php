<?php
require_once "includes/db.php";

$successMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["customer_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (
        empty($name) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        empty($subject) ||
        empty($message)
    ) {
        $errorMessage = "Please fill in all fields correctly.";
    } else {
        try {
            $sql = "INSERT INTO messages
            (customer_name, email, subject, message)
            VALUES (?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name, $email, $subject, $message
            ]);

            $successMessage = "Your message has been sent successfully!";

        } catch (PDOException $e) {
            $errorMessage = "Sorry, we could not send your message.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - The Golden Plate</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>The Golden Plate</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="about.php">About Us</a>
        <a href="reservation.php">Reservation</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<section class="contact-section">
    <h2>Contact Us</h2>
    <p>We would love to hear from you!</p>

    <p>Address: Kigali, Rwanda</p>
    <p>Phone: +250 780 000 000</p>
    <p>Email: info@goldenplate.com</p>

    <?php if ($successMessage): ?>
        <p style="color: green;">
            <?php echo htmlspecialchars($successMessage); ?>
        </p>
    <?php endif; ?>

    <?php if ($errorMessage): ?>
        <p style="color: red;">
            <?php echo htmlspecialchars($errorMessage); ?>
        </p>
    <?php endif; ?>

    <form action="contact.php" method="POST">
        <label>Your Name</label>
        <input type="text" name="customer_name" required>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Subject</label>
        <input type="text" name="subject" required>

        <label>Your Message</label>
        <textarea name="message" required></textarea>

        <button type="submit">Send Message</button>
    </form>
</section>

<footer>
    <p>&copy; 2026 The Golden Plate. All rights reserved.</p>
</footer>

</body>
</html>