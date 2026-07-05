<?php
require_once 'includes/config.php';

if (!isset($_SESSION['last_registration'])) {
    header('Location: index.php');
    exit;
}

$regNumber = $_SESSION['last_registration'];
// Optional: Clear session if you don't want them to refresh the page, but keeping it lets them view the QR again.

$qrData = urlencode("RSVP:" . $regNumber);
$qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={$qrData}";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Confirmed</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .confirmation-card {
            max-width: 500px;
            margin: 4rem auto;
            text-align: center;
        }
        .qr-code {
            margin: 2rem 0;
            background: white;
            padding: 1rem;
            border-radius: 12px;
            display: inline-block;
        }
        .reg-number {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: 2px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="background-animation"></div>
    
    <main class="container">
        <div class="card confirmation-card">
            <h2>🎉 You're In!</h2>
            <p>Your registration was successfull</p>
            
            <!-- <div class="qr-code">
                <img src="<?= $qrUrl ?>" alt="QR Code">
            </div> -->
            
            <!-- <p>Registration Number</p>
            <div class="reg-number"><?= htmlspecialchars($regNumber) ?></div> -->
            
            <!-- <p class="text-muted" style="margin-bottom: 2rem; font-size: 0.9rem;">
                Please save this QR code or Registration Number for check-in on the event day.
            </p> -->
            
            <a href="index.php" class="btn-primary" style="display: inline-block; text-decoration: none;">Back to Home</a>
        </div>
    </main>
</body>
</html>
