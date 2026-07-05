<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// Check CSRF
if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
    echo json_encode(['success' => false, 'message' => 'CSRF token validation failed.']);
    exit;
}

// Check if registration is open and slots available
if (!canRegister($pdo)) {
    echo json_encode(['success' => false, 'message' => 'Registration is currently closed or maximum capacity reached.']);
    exit;
}

// Sanitize inputs
$fullName = sanitize($_POST['full_name'] ?? '');
$batch = sanitize($_POST['batch'] ?? '');

// Basic validation
if (empty($fullName) || empty($batch)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

// Generate Reg Number
$regNumber = generateRegistrationNumber($pdo);

try {
    $stmt = $pdo->prepare("INSERT INTO participants (registration_number, full_name, batch) VALUES (?, ?, ?)");
    $stmt->execute([$regNumber, $fullName, $batch]);
    
    $_SESSION['last_registration'] = $regNumber;
    
    echo json_encode([
        'success' => true, 
        'message' => 'Registration successful!',
        'registration_number' => $regNumber,
        'redirect' => 'confirmation.php'
    ]);
} catch (PDOException $e) {
    // Handle duplicate entry etc if needed, though RegNumber should be unique
    echo json_encode(['success' => false, 'message' => 'Database error during registration.']);
}
?>
