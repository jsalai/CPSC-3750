<?php
session_start();
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'];
  $password = hash('sha256', $_POST['password']);
  $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND password = ?");
  $stmt->bind_param("ss", $email, $password);
  $stmt->execute();
  $stmt->store_result();
  if ($stmt->num_rows === 1) {
    $stmt->bind_result($user_id);
    $stmt->fetch();
    $_SESSION['user_id'] = $user_id;
    $cartResult = $conn->prepare("SELECT product_id, quantity FROM carts WHERE user_id = ?");
    $cartResult->bind_param("i", $_SESSION['user_id']);
    $cartResult->execute();
    $items = $cartResult->get_result();
    $_SESSION['cart'] = [];
    while ($item = $items->fetch_assoc()) {
  $_SESSION['cart'][$item['product_id']] = $item['quantity'];
}

    header("Location: index.php");
    exit;
  } else {
    $error = "Invalid email or password.";
  }
  $stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <h1>Login</h1>
  <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
  <form method="post">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Login</button>
  </form>
</body>
</html>