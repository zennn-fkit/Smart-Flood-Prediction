<?php
require '../db.php';

// Filters
$statusFilter = isset($_GET['status']) ? $_GET['status'] : '';
$dateFilter = isset($_GET['date']) ? $_GET['date'] : '';

$sql = "SELECT n.*, r.name as recipient_name FROM notifications n LEFT JOIN recipients r ON n.recipient_id = r.id WHERE 1=1";
$params = [];

if ($statusFilter) {
    $sql .= " AND n.status = ?";
    $params[] = $statusFilter;
}
if ($dateFilter) {
    $sql .= " AND DATE(n.created_at) = ?";
    $params[] = $dateFilter;
}

$sql .= " ORDER BY n.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification Logs - Flood Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2>Notification Logs</h2>
        <a href="../dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>
        <a href="manage_recipients.php" class="btn btn-primary mb-3">Manage Recipients</a>
        <a href="test_notification.php" class="btn btn-warning mb-3">Test Notification</a>

        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <select class="form-select" name="status">
                            <option value="">All Status</option>
                            <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="sent" <?= $statusFilter === 'sent' ? 'selected' : '' ?>>Sent</option>
                            <option value="failed" <?= $statusFilter === 'failed' ? 'selected' : '' ?>>Failed</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" class="form-control" name="date" value="<?= $dateFilter ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Recipient</th>
                            <th>Phone</th>
                            <th>Message</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?= $log['created_at'] ?></td>
                            <td><?= htmlspecialchars($log['recipient_name'] ?? 'Unknown') ?></td>
                            <td><?= htmlspecialchars($log['phone']) ?></td>
                            <td><?= htmlspecialchars($log['message']) ?></td>
                            <td>
                                <span class="badge bg-<?= $log['status'] === 'sent' ? 'success' : ($log['status'] === 'pending' ? 'warning' : 'danger') ?>">
                                    <?= $log['status'] ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
