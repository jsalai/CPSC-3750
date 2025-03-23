<?php
require_once 'secure_session.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

//Regenerate ID iteratively
if (rand(1, 100) <= 10) {
    session_regenerate_id(true);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Welcome, <?= htmlspecialchars($_SESSION['user_id']) ?></h2>
    <p>Last activity: <?= date('Y-m-d H:i:s',  $_SESSION['last_activity']) ?></p>
    <a href="logout.php">Logout</a>
</body>
</html>
