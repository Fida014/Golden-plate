<?php
require_once "includes/db.php";

$successMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["customer_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $date = $_POST["reservation_date"] ?? "";
    $time = $_POST["reservation_time"] ?? "";
    $guests = $_POST["guests"] ?? "";

    if (
        empty($name) || empty($phone) ||
        empty($date) || empty($time) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !filter_var($guests, FILTER_VALIDATE_INT) ||
        $guests < 1 || $guests > 20 ||
        $date < date("Y-m-d")
    ) {
        $errorMessage = "Please enter valid reservation details.";
    } else {
        try {
            $sql = "INSERT INTO reservations
            (customer_name, email, phone, reservation_date, reservation_time, guests)
            VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name, $email, $phone, $date, $time, $guests
            ]);

            $successMessage = "Your table reservation was successful!";
        } catch (PDOException $e) {
            $errorMessage = "Sorry, we could not save your reservation.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservations | The Golden Plate</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="logo">The Golden Plate</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="menu.php">Our Menu</a>
        <a href="about.php">About Us</a>
        <a href="reservation.php">Reservations</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<section class="reservation-section">

    <h1>Reserve Your Table</h1>
    <p>We look forward to welcoming you!</p>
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
    <form action="reservation.php" method="POST">

        <input type="text" name="customer_name"
        placeholder="Full Name" required>

        <input type="email" name="email"
        placeholder="Email Address" required>

        <input type="tel" name="phone"
        placeholder="Telephone Number" required>

        <label>Reservation Date</label>
        <input type="date" name="reservation_date" required>

        <label>Reservation Time</label>
        <input type="time" name="reservation_time" required>

        <label>Number of Guests</label>
        <input type="number" name="guests"
        min="1" max="20" required>

        <button type="submit" name="reserve">
            Book My Table
        </button>

    </form>

</section>

<footer>
    <p>&copy; 2026 The Golden Plate. All Rights Reserved.</p>
</footer>

</body>
</html>
