<?php
require_once '../includes/config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reg_open = isset($_POST['registration_open']) ? 1 : 0;
    
    $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'registration_open'")->execute([$reg_open]);
    
    $message = "Settings updated successfully.";
    
    // Refresh settings in current scope
    $settings['registration_open'] = $reg_open;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Settings</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-nav { display: flex; gap: 1rem; margin-bottom: 2rem; }
        .admin-nav a { color: var(--primary); text-decoration: none; font-weight: bold; }
        .settings-card { max-width: 500px; margin: 0 auto; }
    </style>
</head>
<body>
    <div class="container">
        <h2>System Settings</h2>
        <nav class="admin-nav">
            <a href="index.php">Dashboard</a>
            <a href="participants.php">Participants</a>
            <a href="attendance.php">Attendance</a>
            <a href="settings.php">Settings</a>
            <a href="logout.php">Logout</a>
        </nav>

        <div class="card settings-card">
            <?php if ($message): ?>
                <div class="message success"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <form method="POST">
                <!-- Max Participants Setting Removed -->
                <div class="checkbox-group">
                    <label>
                        <input type="checkbox" name="registration_open" <?= $settings['registration_open'] ? 'checked' : '' ?>>
                        Registration is Open
                    </label>
                </div>
                <button type="submit" class="btn-primary">Save Settings</button>
            </form>
        </div>
    </div>
</body>
</html>
