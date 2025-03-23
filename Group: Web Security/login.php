<?php
require_once 'secure_session.php';

$error = '';
$csrf_token =  bin2hex(random_bytes(32));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die('CSRF token validation failed');
    }
    
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $password = $_POST['password'];
    
    // Hardcoded credentials (replace with database lookup in real application)
    $valid_username =  'admin';
    $valid_password_hash = password_hash('password123', PASSWORD_DEFAULT);
    
    if ($username === $valid_username && password_verify($password, $valid_password_hash)) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $valid_username;
        $_SESSION['last_activity'] = time();
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid credentials';
    }
}

$_SESSION['csrf_token'] = $csrf_token;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <?php if ($error): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
        Username:<input type="text" name="username" required><br>
        Password: <input type="password" name="password" required><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>
