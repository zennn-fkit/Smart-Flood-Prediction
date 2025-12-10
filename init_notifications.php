<?php
require 'db.php';

try {
    // Create recipients table
    $pdo->exec("CREATE TABLE IF NOT EXISTS recipients (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        phone VARCHAR(15) NOT NULL,
        status ENUM('active', 'inactive') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Create notifications table
    $pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        recipient_id INT,
        phone VARCHAR(15) NOT NULL,
        message TEXT NOT NULL,
        status ENUM('pending', 'sent', 'failed') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        sent_at TIMESTAMP NULL,
        FOREIGN KEY (recipient_id) REFERENCES recipients(id) ON DELETE SET NULL
    )");

    // Insert sample recipients if empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM recipients");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO recipients (name, phone, status) VALUES 
            ('Budi Santoso', '081234567890', 'active'),
            ('Siti Aminah', '081987654321', 'active'),
            ('Pak RT', '081223344556', 'active')
        ");
        echo "Sample recipients inserted.<br>";
    }

    echo "Tables created successfully.";

} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage());
}
?>
