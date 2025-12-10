<?php
// Function to check water level and queue SMS if needed
function checkAndSendAlert($water_level) {
    global $pdo;

    if ($water_level > 50) {
        try {
            // Get active recipients
            $stmt = $pdo->query("SELECT id, phone FROM recipients WHERE status = 'active'");
            $recipients = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $message = "⚠️ PERINGATAN BANJIR! Level air: {$water_level}cm. Hubungi petugas segera!";
            $count = 0;

            $insertStmt = $pdo->prepare("INSERT INTO notifications (recipient_id, phone, message, status) VALUES (?, ?, ?, 'pending')");

            foreach ($recipients as $r) {
                // Check if we recently sent a notification to this user to avoid spam (optional, but good practice)
                // For now, as per requirements, we just queue it.
                // In a real app, we might want a cooldown period.
                
                $insertStmt->execute([$r['id'], $r['phone'], $message]);
                $count++;
            }

            return ['status' => 'success', 'queued' => $count];

        } catch (PDOException $e) {
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    return ['status' => 'no_alert_needed'];
}
?>
