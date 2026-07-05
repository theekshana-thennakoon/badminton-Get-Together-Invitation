<?php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $stmt = $pdo->prepare("SELECT id, password_hash FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_id'] = $admin['id'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .login-card { max-width: 400px; margin: 10vh auto; }
    </style>
</head>
<body>
    <div class="background-animation"></div>
    <div class="container">
        <div class="card login-card" style="text-align: center;">
            <div class="card-icon"><i class="bi bi-shield-lock-fill"></i></div>
            <h2 style="margin-bottom: 1.5rem; color: var(--text-main);">Admin Access</h2>
            
            <?php if (isset($error)): ?>
                <div class="message error" style="margin-bottom: 1rem;"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form method="POST" style="text-align: left;">
                <div class="form-group">
                    <label><i class="bi bi-person" style="margin-right: 5px;"></i>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label><i class="bi bi-key" style="margin-right: 5px;"></i>Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1rem;">Login <i class="bi bi-box-arrow-in-right" style="margin-left: 5px;"></i></button>
            </form>
        </div>
    </div>
</body>
</html>
