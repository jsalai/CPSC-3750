<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$productId = intval($_POST['product_id']);
$quantity = intval($_POST['quantity']);
$userId = $_SESSION['user_id'];

// Save to database cart
$stmt = $conn->prepare("
  INSERT INTO carts (user_id, product_id, quantity)
  VALUES (?, ?, ?)
  ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)
");
$stmt->bind_param("iii", $userId, $productId, $quantity);
$stmt->execute();

// Sync with session cart
$_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + $quantity;

header("Location: cart.php");
exit;
