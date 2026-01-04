<?php
/**
 * Author : Salim Nazir / JA Square
 * Logic  : Drop & Recreate Tables (Logs + Settings + Admin Config)
 * Updated: 2026-01-02
 */
include 'db_connect.php';

if (session_status() === PHP_SESSION_NONE) { session_start(); }

$logs_table = $table_prefix . "visitor_logs";
$settings_table = $table_prefix . "settings";

$success = false;
$error_msg = "";

try {
    // 1. Recreate Visitor Logs
    $conn->query("DROP TABLE IF EXISTS $logs_table");
    $create_logs_sql = "CREATE TABLE $logs_table (
        id INT AUTO_INCREMENT PRIMARY KEY,
        ip_address VARCHAR(45),
        city VARCHAR(100),
        region VARCHAR(100),
        country VARCHAR(10),
        loc VARCHAR(50),
        org VARCHAR(255),
        postal VARCHAR(20),
        timezone VARCHAR(100),
        user_agent TEXT,
        visit_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $conn->query($create_logs_sql);

    // 2. Recreate Settings Table (Using TEXT for values)
    $conn->query("DROP TABLE IF EXISTS $settings_table");
    $create_settings_sql = "CREATE TABLE $settings_table (
        setting_key VARCHAR(50) PRIMARY KEY,
        setting_value TEXT
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $conn->query($create_settings_sql);

    // 3. Prepare Default Data
    $default_adsense = "ca-pub-YOUR_ID"; 
    $admin_user = "admin";
    // Fresh hash for 'admin123'
    $admin_pass_hash = password_hash("admin123", PASSWORD_DEFAULT);

    // 4. Use Prepared Statements for insertion (Prevents character stripping)
    $stmt = $conn->prepare("INSERT INTO $settings_table (setting_key, setting_value) VALUES (?, ?)");
    
    // Insert AdSense
    $key_ads = 'adsense_id';
    $stmt->bind_param("ss", $key_ads, $default_adsense);
    $stmt->execute();
    
    // Insert Username
    $key_user = 'admin_user';
    $stmt->bind_param("ss", $key_user, $admin_user);
    $stmt->execute();
    
    // Insert Password Hash
    $key_pass = 'admin_pass';
    $stmt->bind_param("ss", $key_pass, $admin_pass_hash);
    $stmt->execute();

    $success = true;
    $stmt->close();
} catch (Exception $e) {
    $success = false;
    $error_msg = $conn->error ?: $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DB Setup | JA Square</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
    <style>
        :root {
            --md-sys-color-primary: #6750A4;
            --md-sys-color-surface: #FEF7FF;
            --md-sys-color-surface-container: #F3EDF7;
            --md-sys-color-outline-variant: #CAC4D0;
        }
        body { font-family: 'Roboto', sans-serif; background-color: var(--md-sys-color-surface); display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .setup-card { background: var(--md-sys-color-surface-container); padding: 40px; border-radius: 28px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); max-width: 450px; width: 90%; text-align: center; }
        .status-circle { width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; background: #EADDFF; color: var(--md-sys-color-primary); }
        .m3-btn { margin-top: 32px; padding: 12px 24px; border-radius: 100px; border: none; background: var(--md-sys-color-primary); color: white; cursor: pointer; font-weight: 500; width: 100%; }
    </style>
</head>
<body>
<div class="setup-card">
    <?php if ($success): ?>
        <div class="status-circle">
            <span class="material-symbols-outlined" style="font-size: 40px;">verified_user</span>
        </div>
        <h2 style="margin: 0; font-weight: 500;">System Repaired</h2>
        <p style="opacity: 0.8; font-size: 0.95rem; margin-top: 8px;">Tables recreated and fresh hashes generated.</p>
        <button class="m3-btn" onclick="window.location.href='admin.php'">Try Admin Login</button>
    <?php else: ?>
        <h2 style="color:red;">Error</h2>
        <p><?php echo $error_msg; ?></p>
    <?php endif; ?>
</div>
</body>
</html>