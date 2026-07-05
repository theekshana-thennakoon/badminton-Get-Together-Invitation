<?php
require_once '../includes/config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';
$messageType = '';

// Handle manual or scanned check-in
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reg_number'])) {
    $regNumber = trim($_POST['reg_number']);
    // Clean up if it contains "RSVP:" from QR
    $regNumber = str_replace('RSVP:', '', $regNumber);
    
    $stmt = $pdo->prepare("SELECT id, status, full_name FROM participants WHERE registration_number = ?");
    $stmt->execute([$regNumber]);
    $participant = $stmt->fetch();
    
    if ($participant) {
        if ($participant['status'] !== 'Registered') {
            $message = "Registration is cancelled.";
            $messageType = "error";
        } else {
            // Check if already checked in
            $checkStmt = $pdo->prepare("SELECT id FROM attendance WHERE participant_id = ?");
            $checkStmt->execute([$participant['id']]);
            if ($checkStmt->fetch()) {
                $message = "Participant {$participant['full_name']} is already checked in!";
                $messageType = "error";
            } else {
                $ins = $pdo->prepare("INSERT INTO attendance (participant_id) VALUES (?)");
                $ins->execute([$participant['id']]);
                $message = "Checked in successfully: {$participant['full_name']}!";
                $messageType = "success";
            }
        }
    } else {
        $message = "Registration number not found.";
        $messageType = "error";
    }
}

// Get recently checked in
$recentStmt = $pdo->query("SELECT p.full_name, p.registration_number, a.check_in_time 
                           FROM attendance a 
                           JOIN participants p ON a.participant_id = p.id 
                           ORDER BY a.check_in_time DESC LIMIT 10");
$recent = $recentStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Check-In</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-nav { display: flex; gap: 1rem; margin-bottom: 2rem; }
        .admin-nav a { color: var(--primary); text-decoration: none; font-weight: bold; }
        .checkin-card { max-width: 600px; margin: 0 auto; text-align: center; }
        .recent-list { margin-top: 2rem; text-align: left; }
        .recent-list li { padding: 0.5rem; border-bottom: 1px solid var(--border); }
    </style>
</head>
<body>
    <div class="container">
        <h2>Attendance Management</h2>
        <nav class="admin-nav">
            <a href="index.php">Dashboard</a>
            <a href="participants.php">Participants</a>
            <a href="attendance.php">Attendance</a>
            <a href="settings.php">Settings</a>
            <a href="logout.php">Logout</a>
        </nav>

        <div class="card checkin-card">
            <h3>Manual / Barcode Check-In</h3>
            <p class="text-muted" style="margin-bottom: 1rem;">Scan QR code or type Registration Number (e.g., BDMN-1234)</p>
            
            <?php if ($message): ?>
                <div class="message <?= $messageType ?>"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="text" name="reg_number" id="reg_number" placeholder="Registration Number" required autofocus style="margin-bottom: 1rem; text-align: center; font-size: 1.2rem;">
                <button type="submit" class="btn-primary">Check In</button>
            </form>
            
            <div class="recent-list">
                <h4>Recent Check-ins</h4>
                <ul style="list-style: none; padding: 0;">
                    <?php foreach ($recent as $r): ?>
                        <li>✅ <strong><?= htmlspecialchars($r['full_name']) ?></strong> (<?= htmlspecialchars($r['registration_number']) ?>) - <?= date('h:i A', strtotime($r['check_in_time'])) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>
