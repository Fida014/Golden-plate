

<?php
require_once "includes/db.php";

$stmt = $pdo->query("SELECT * FROM menu_items ORDER BY id ASC");
$menu = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Menu | The Golden Plate</title>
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

<section class="menu-section">
    <h1>Our Delicious Menu</h1>
    <p>Discover delicious meals prepared with love.</p>

    <input type="text" id="searchInput"
    placeholder="Search for a meal...">

    <select id="categoryFilter">
        <option value="all">All Categories</option>
        <option value="Main Course">Main Course</option>
        <option value="Fast Food">Fast Food</option>
        <option value="Snacks">Snacks</option>
        <option value="Starters">Starters</option>
        <option value="Drinks">Drinks</option>
    </select>

    <div class="menu-container">

       <?php foreach ($menu as $item): ?>

<div class="menu-card"
     data-name="<?php echo htmlspecialchars($item['item_name']); ?>"
     data-category="<?php echo htmlspecialchars($item['category']); ?>">

    <img src="images/<?php echo htmlspecialchars($item['image']); ?>"
         alt="<?php echo htmlspecialchars($item['item_name']); ?>">

    <h3><?php echo htmlspecialchars($item['item_name']); ?></h3>

    <p><?php echo htmlspecialchars($item['description']); ?></p>

    <h4><?php echo number_format($item['price']); ?> RWF</h4>

</div>

<?php endforeach; ?>

    </div>
</section>

<footer>
    <p>&copy; 2026 The Golden Plate. All Rights Reserved.</p>
    <p>Contact: info@goldenplate.com | +250 788 000 000</p>
</footer>

<script src="js/script.js"></script>

</body>
</html>
