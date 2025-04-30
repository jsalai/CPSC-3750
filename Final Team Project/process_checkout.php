<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
  header("Location: login.php");
  exit;
}

$userId = $_SESSION['user_id'];
$cart = $_SESSION['cart'];
$discount = $_SESSION['discount'] ?? 0;

$total = 0;
foreach ($cart as $productId => $qty) {
  $stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
  $stmt->bind_param("i", $productId);
  $stmt->execute();
  $result = $stmt->get_result();
  $product = $result->fetch_assoc();
  $total += $product['price'] * $qty;
}

$totalAfterDiscount = $total - ($total * $discount);

// Insert order
$stmt = $conn->prepare("INSERT INTO orders (user_id, total, order_date) VALUES (?, ?, NOW())");
$stmt->bind_param("id", $userId, $totalAfterDiscount);
$stmt->execute();
$orderId = $stmt->insert_id;

// Order items
foreach ($cart as $productId => $qty) {
  $stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
  $stmt->bind_param("i", $productId);
  $stmt->execute();
  $result = $stmt->get_result();
  $product = $result->fetch_assoc();
  $priceEach = $product['price'];

  $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_each) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("iiid", $orderId, $productId, $qty, $priceEach);
  $stmt->execute();
}

// Clear session and database cart
$stmt = $conn->prepare("DELETE FROM carts WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();

unset($_SESSION['cart']);
unset($_SESSION['discount']);

header("Location: confirmation.php");
exit;
