<?php
/**
 * Midnight Cron Job — Mark open attendance records without checkout as 'miss_punched'
 * Schedule: 5 0 * * * /usr/bin/php /path/to/api/cron/mark_miss_punched.php
 */

date_default_timezone_set('Asia/Kolkata');

require_once __DIR__ . '/../config/database.php';

try {
    $db = Database::getInstance()->getConnection();

    $stmt = $db->prepare("
        UPDATE attendance
        SET status = 'miss_punched',
            notes = TRIM(CONCAT(COALESCE(notes, ''), ' [Missed checkout]'))
        WHERE date < CURDATE()
          AND checkout_time IS NULL
          AND status != 'miss_punched'
    ");
    $stmt->execute();

    $updated = $stmt->rowCount();
    echo "[" . date('Y-m-d H:i:s') . "] Marked {$updated} open attendance record(s) as miss_punched.\n";
} catch (Exception $e) {
    echo "[" . date('Y-m-d H:i:s') . "] Error: " . $e->getMessage() . "\n";
    exit(1);
}
