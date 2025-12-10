<?php
require '../db.php';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $name = $_POST['name'];
            $phone = $_POST['phone'];
            $status = $_POST['status'];

            // Basic validation
            if (preg_match('/^(62|08)[0-9]{8,13}$/', $phone)) {
                $stmt = $pdo->prepare("INSERT INTO recipients (name, phone, status) VALUES (?, ?, ?)");
                $stmt->execute([$name, $phone, $status]);
            } else {
                $error = "Invalid phone number format. Must start with 62 or 08.";
            }
        } elseif ($_POST['action'] === 'delete') {
            $id = $_POST['id'];
            $stmt = $pdo->prepare("DELETE FROM recipients WHERE id = ?");
            $stmt->execute([$id]);
        } elseif ($_POST['action'] === 'bulk_upload') {
            // Simple CSV text area parsing
            $csvData = $_POST['csv_data'];
            $lines = explode("\n", $csvData);
            foreach ($lines as $line) {
                $data = str_getcsv($line);
                if (count($data) >= 2) {
                    $name = trim($data[0]);
                    $phone = trim($data[1]);
                    // Default active
                    if (preg_match('/^(62|08)[0-9]{8,13}$/', $phone)) {
                        $stmt = $pdo->prepare("INSERT INTO recipients (name, phone, status) VALUES (?, ?, 'active')");
                        $stmt->execute([$name, $phone]);
                    }
                }
            }
        }
    }
}

// Fetch Recipients
$stmt = $pdo->query("SELECT * FROM recipients ORDER BY created_at DESC");
$recipients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Recipients - Flood Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2>Manage SMS Recipients</h2>
        <a href="../dashboard.php" class="btn btn-secondary mb-3">Back to Dashboard</a>
        <a href="notifications_log.php" class="btn btn-info mb-3">View Logs</a>
        <a href="test_notification.php" class="btn btn-warning mb-3">Test Notification</a>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-header">Add New Recipient</div>
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <input type="hidden" name="action" value="add">
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="name" placeholder="Name" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control" name="phone" placeholder="Phone (e.g., 0812...)" required>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" name="status">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Add</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">Bulk Upload (CSV)</div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="bulk_upload">
                    <div class="mb-3">
                        <label class="form-label">Paste CSV Content (Name,Phone)</label>
                        <textarea class="form-control" name="csv_data" rows="3" placeholder="John Doe,08123456789&#10;Jane Doe,08198765432"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Upload</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Recipients List</div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recipients as $r): ?>
                        <tr>
                            <td><?= $r['id'] ?></td>
                            <td><?= htmlspecialchars($r['name']) ?></td>
                            <td><?= htmlspecialchars($r['phone']) ?></td>
                            <td>
                                <span class="badge bg-<?= $r['status'] === 'active' ? 'success' : 'secondary' ?>">
                                    <?= $r['status'] ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" onsubmit="return confirm('Are you sure?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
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
