<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
  $productId = intval($_POST['product_id']);
  $rating = intval($_POST['rating']);
  $comment = trim($_POST['comment']);
  $userId = $_SESSION['user_id'];

  $stmt = $conn->prepare("INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
  $stmt->bind_param("iiis", $productId, $userId, $rating, $comment);
  $stmt->execute();
}
header("Location: product.php?id=" . $_POST['product_id']);
exit;
