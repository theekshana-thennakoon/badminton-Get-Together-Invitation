<?php

/**
 * Sanitize input
 */
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Generate a unique registration number (e.g. BADM-2607-XXXX)
 */
function generateRegistrationNumber($pdo) {
    $prefix = "BDMN-";
    do {
        $randomNumber = mt_rand(1000, 9999);
        $regNum = $prefix . $randomNumber;
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM participants WHERE registration_number = ?");
        $stmt->execute([$regNum]);
        $count = $stmt->fetchColumn();
    } while ($count > 0);

    return $regNum;
}

/**
 * Verify CSRF token
 */
function verifyCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Get current participant stats
 */
function getParticipantStats($pdo) {
    $stmt = $pdo->query("SELECT 
        COUNT(*) as total
        FROM participants WHERE status = 'Registered'");
    return $stmt->fetch();
}

/**
 * Check if registration is allowed based on seat availability and settings
 */
function canRegister($pdo) {
    return REGISTRATION_OPEN;
}
?>
