<?php
require_once '../includes/config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("UPDATE participants SET status = 'Cancelled' WHERE id = ?")->execute([$id]);
    header("Location: participants.php");
    exit;
}

// Handle Export CSV
if (isset($_GET['export']) && $_GET['export'] == 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="participants.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Reg Number', 'Name', 'Batch', 'Status']);
    
    $stmt = $pdo->query("SELECT * FROM participants ORDER BY created_at DESC");
    while ($row = $stmt->fetch()) {
        fputcsv($output, [
            $row['registration_number'], $row['full_name'], $row['batch'], $row['status']
        ]);
    }
    fclose($output);
    exit;
}

$search = $_GET['search'] ?? '';
$query = "SELECT * FROM participants WHERE full_name LIKE ? OR registration_number LIKE ? ORDER BY created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute(["%$search%", "%$search%"]);
$participants = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participants List</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-nav { display: flex; gap: 1rem; margin-bottom: 2rem; }
        .admin-nav a { color: var(--primary); text-decoration: none; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: 0.8rem; text-align: left; border-bottom: 1px solid var(--border); }
        th { background: rgba(0,0,0,0.05); color: var(--primary); }
        .btn-small { padding: 0.3rem 0.6rem; background: var(--primary); color: white; text-decoration: none; border-radius: 4px; font-size: 0.9rem; }
        .btn-danger { background: #ef4444; }
    </style>
</head>
<body>
    <div class="container" style="max-width: 1200px;">
        <h2>Participants Management</h2>
        <nav class="admin-nav">
            <a href="index.php">Dashboard</a>
            <a href="participants.php">Participants</a>
            <a href="attendance.php">Attendance</a>
            <a href="settings.php">Settings</a>
            <a href="logout.php">Logout</a>
        </nav>

        <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
            <form method="GET" style="display: flex; gap: 0.5rem;">
                <input type="text" name="search" placeholder="Search name or reg #" value="<?= htmlspecialchars($search) ?>" style="width: 300px; padding: 0.5rem;">
                <button type="submit" class="btn-primary" style="width: auto; padding: 0.5rem 1rem;">Search</button>
            </form>
            <a href="?export=csv" class="btn-primary" style="width: auto; padding: 0.5rem 1rem; text-decoration: none;">Export CSV</a>
        </div>

        <div style="overflow-x: auto;">
            <table>
                <tr>
                    <th>Reg #</th>
                    <th>Name</th>
                    <th>Batch</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($participants as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['registration_number']) ?></td>
                    <td><?= htmlspecialchars($p['full_name']) ?></td>
                    <td><?= htmlspecialchars($p['batch'] ?? '') ?></td>
                    <td>
                        <span style="color: <?= $p['status'] == 'Registered' ? 'var(--primary)' : '#ef4444' ?>;">
                            <?= htmlspecialchars($p['status']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($p['status'] == 'Registered'): ?>
                            <a href="?delete=<?= $p['id'] ?>" class="btn-small btn-danger" onclick="return confirm('Cancel this registration?');">Cancel</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</body>
</html>
