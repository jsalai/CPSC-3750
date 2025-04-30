<?php
session_start();
include 'db.php';

if (!isset($_GET['id'])) {
  header("Location: index.php");
  exit;
}

$productId = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

$reviews = $conn->query("SELECT r.rating, r.comment, u.name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = $productId ORDER BY r.created_at DESC");
$avgQuery = $conn->query("SELECT AVG(rating) as avg_rating FROM reviews WHERE product_id = $productId");
$avgRow = $avgQuery->fetch_assoc();
$avg = round($avgRow['avg_rating'], 1);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($product['name']); ?></title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <h1><?php echo htmlspecialchars($product['name']); ?></h1>
    <nav class="top-nav">
      <a class="nav-btn" href="index.php">Home</a>
      <a class="nav-btn" href="features.html">Features</a>
      <a class="nav-btn" href="about.html">About</a>
      <a class="nav-btn" href="proposal.html">Proposal</a>
      <a class="nav-btn" href="cart.php">Cart</a>
    </nav>
  </header>
  <main>
    <?php if (!empty($product['image_url'])): ?>
      <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
    <?php endif; ?>

    <p><?php echo htmlspecialchars($product['description']); ?></p>
    <p><strong>Price:</strong> $<?php echo number_format($product['price'], 2); ?></p>
    <p><strong>Average Rating:</strong> <?php echo $avg ? "$avg / 5" : "No ratings yet"; ?></p>

    <form action="process_add_to_cart.php" method="post">
      <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
      <input type="number" name="quantity" value="1" min="1">
      <button type="submit">Add to Cart</button>
    </form>

    <h3>Leave a Review</h3>
    <?php if (isset($_SESSION['user_id'])): ?>
      <form method="POST" action="submit_review.php">
        <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
        <label for="rating">Rating (1–5):</label>
        <input type="number" name="rating" min="1" max="5" required>
        <br>
        <textarea name="comment" placeholder="Write your review..." rows="4" cols="50"></textarea>
        <br>
        <button type="submit">Submit Review</button>
      </form>
    <?php else: ?>
      <p><a href="login.php">Log in</a> to leave a review.</p>
    <?php endif; ?>

    <h3>Reviews</h3>
    <?php if ($reviews->num_rows > 0): ?>
      <?php while ($row = $reviews->fetch_assoc()): ?>
        <div class="review">
          <strong><?php echo htmlspecialchars($row['name']); ?>:</strong>
          <span>Rating: <?php echo $row['rating']; ?>/5</span>
          <p><?php echo htmlspecialchars($row['comment']); ?></p>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No reviews yet.</p>
    <?php endif; ?>
  </main>
</body>
</html>
