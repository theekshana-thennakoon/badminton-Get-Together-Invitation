<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$stats = getParticipantStats($pdo);
$stats['max'] = MAX_PARTICIPANTS;
$stats['percentage'] = ($stats['total'] / MAX_PARTICIPANTS) * 100;
$stats['open'] = REGISTRATION_OPEN;

echo json_encode($stats);
?>
