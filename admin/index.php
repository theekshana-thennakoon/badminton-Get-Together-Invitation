<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$stats = getParticipantStats($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-nav { display: flex; gap: 1rem; margin-bottom: 2rem; }
        .admin-nav a { color: var(--primary); text-decoration: none; font-weight: bold; }
        .stat-card { background: rgba(0,0,0,0.2); padding: 1.5rem; border-radius: 12px; text-align: center; }
        .stat-card h3 { font-size: 2.5rem; color: var(--primary); margin: 0; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Admin Dashboard</h2>
        <nav class="admin-nav">
            <a href="index.php">Dashboard</a>
            <a href="participants.php">Participants</a>
            <a href="attendance.php">Attendance</a>
            <a href="settings.php">Settings</a>
            <a href="logout.php">Logout</a>
        </nav>

        <div class="grid-2">
            <div class="stat-card">
                <h3><?= $stats['total'] ?></h3>
                <p>Total Registered</p>
            </div>
            <div class="stat-card">
                <h3><?= REGISTRATION_OPEN ? 'Open' : 'Closed' ?></h3>
                <p>Registration Status</p>
            </div>
        </div>
    </div>
</body>
</html>
