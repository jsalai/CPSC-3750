<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db.php';

$sortQuery = "";
if (isset($_GET['sort'])) {
  if ($_GET['sort'] === 'price_asc') {
    $sortQuery = " ORDER BY price ASC";
  } elseif ($_GET['sort'] === 'price_desc') {
    $sortQuery = " ORDER BY price DESC";
  }
}

$result = $conn->query("SELECT * FROM products" . $sortQuery);
if (!$result) {
    die("Query error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Online Store</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <h1>Online Store</h1>
    <nav class="top-nav">
      <a class="nav-btn" href="index.php">Home</a>
      <a class="nav-btn" href="about.html">About</a>
      <a class="nav-btn" href="features.html">Features</a>
      <a class="nav-btn" href="proposal.html">Proposal</a>
      <a class="nav-btn" href="cart.php">Cart</a>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a class="nav-btn" href="orders.php">Orders</a>
        <a class="nav-btn" href="logout.php">Logout</a>
      <?php else: ?>
        <a class="nav-btn" href="login.php">Login</a>
        <a class="nav-btn" href="register.php">Register</a>
      <?php endif; ?>
    </nav>
  </header>
  <main>
    <form method="GET" class="sort-form">
      <label for="sort">Sort by:</label>
      <select name="sort" id="sort" onchange="this.form.submit()">
        <option value="">Default</option>
        <option value="price_asc" <?php if ($_GET['sort'] === 'price_asc') echo 'selected'; ?>>Price: Low to High</option>
        <option value="price_desc" <?php if ($_GET['sort'] === 'price_desc') echo 'selected'; ?>>Price: High to Low</option>
      </select>
    </form>

    <div class="product-grid">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="product-tile">
          <?php if (!empty($row['image_url'])): ?>
            <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="product-image">
          <?php endif; ?>
          <h2><?php echo htmlspecialchars($row['name']); ?></h2>
          <p><?php echo htmlspecialchars($row['description']); ?></p>
          <p>$<?php echo number_format($row['price'], 2); ?></p>
          <form action="process_add_to_cart.php" method="post">
            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
            <input type="number" name="quantity" value="1" min="1">
            <button type="submit">Add to Cart</button>
          </form>
        </div>
      <?php endwhile; ?>
    </div>
  </main>
</body>
</html>
