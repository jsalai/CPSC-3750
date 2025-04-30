<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['discount_code'])) {
  $code = trim($_POST['discount_code']);
  if ($code === 'SAVE10') {
    $_SESSION['discount'] = 0.10;
  }
}
header('Location: cart.php');
exit;
