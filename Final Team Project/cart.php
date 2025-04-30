<?php
session_start();
include 'db.php';

$cart = $_SESSION['cart'] ?? [];

$total = 0;
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Your Cart</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <h1>Your Cart</h1>
    <nav class="top-nav">
      <a class="nav-btn" href="index.php">Home</a>
      <a class="nav-btn" href="features.html">Features</a>
      <a class="nav-btn" href="about.html">About</a>
      <a class="nav-btn" href="proposal.html">Proposal</a>
      <a class="nav-btn" href="logout.php">Logout</a>
    </nav>
  </header>
  <main>
    <?php if (empty($cart)): ?>
      <p>Your cart is empty.</p>
    <?php else: ?>
      <table>
        <tr>
          <th>Product</th>
          <th>Quantity</th>
          <th>Price</th>
          <th>Subtotal</th>
        </tr>
        <?php foreach ($cart as $productId => $quantity): 
          $stmt = $conn->prepare("SELECT name, price FROM products WHERE id = ?");
          $stmt->bind_param("i", $productId);
          $stmt->execute();
          $result = $stmt->get_result();
          $product = $result->fetch_assoc();
          $subtotal = $product['price'] * $quantity;
          $total += $subtotal;
        ?>
          <tr>
            <td><?php echo htmlspecialchars($product['name']); ?></td>
            <td><?php echo $quantity; ?></td>
            <td>$<?php echo number_format($product['price'], 2); ?></td>
            <td>$<?php echo number_format($subtotal, 2); ?></td>
          </tr>
        <?php endforeach; ?>
      </table>

      <form method="POST" action="apply_discount.php" style="margin-top: 20px;">
        <label for="discount_code">Enter Discount Code:</label>
        <input type="text" name="discount_code" id="discount_code">
        <button type="submit">Apply</button>
      </form>

      <?php
        $discount = $_SESSION['discount'] ?? 0;
        $discountAmount = $total * $discount;
        $totalAfterDiscount = $total - $discountAmount;
      ?>

      <p><strong>Total: $<?php echo number_format($total, 2); ?></strong></p>
      <?php if ($discount > 0): ?>
        <p><strong>Discount Applied (<?php echo $discount * 100; ?>%): -$<?php echo number_format($discountAmount, 2); ?></strong></p>
        <p><strong>Total After Discount: $<?php echo number_format($totalAfterDiscount, 2); ?></strong></p>
      <?php endif; ?>

      <form method="POST" action="process_checkout.php">
        <button type="submit">Checkout</button>
      </form>
    <?php endif; ?>
  </main>
</body>
</html>
