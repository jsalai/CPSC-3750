<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$userId = $_SESSION['user_id'];
$orders = $conn->query("SELECT * FROM orders WHERE user_id = $userId ORDER BY order_date DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Your Orders</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <h1>Your Order History</h1>
    <nav class="top-nav">
      <a class="nav-btn" href="index.php">Home</a>
      <a class="nav-btn" href="cart.php">Cart</a>
      <a class="nav-btn" href="orders.php">Orders</a>
      <a class="nav-btn" href="logout.php">Logout</a>
    </nav>
  </header>
  <main>
    <?php if ($orders->num_rows > 0): ?>
      <?php while ($order = $orders->fetch_assoc()): ?>
        <div class="order">
          <h3>Order #<?php echo $order['id']; ?> – <?php echo $order['order_date']; ?></h3>
          <p>Total: $<?php echo number_format($order['total'], 2); ?></p>
          <ul>
            <?php
              $stmt = $conn->prepare("
                SELECT p.name, oi.quantity, oi.price_each
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = ?
              ");
              $stmt->bind_param("i", $order['id']);
              $stmt->execute();
              $items = $stmt->get_result();
              while ($item = $items->fetch_assoc()):
            ?>
              <li><?php echo $item['name']; ?> x<?php echo $item['quantity']; ?> – $<?php echo number_format($item['price_each'], 2); ?></li>
            <?php endwhile; ?>
          </ul>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>You have not placed any orders yet.</p>
    <?php endif; ?>
  </main>
</body>
</html>
