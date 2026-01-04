<?php
/**
 * Author : Salim Nazir / JA Square
 * Module : Admin Dashboard (M3)
 * Logic  : Session-Protected Control Panel + AdSense + IP Logs
 * Updated: 2026-01-02
 */

// 1. Security Check: Redirect to admin.php if not logged in
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    header("Location: admin.php");
    exit;
}

include 'header.php'; // Includes db_connect.php

$settings_table = $table_prefix . "settings";
$logs_table = $table_prefix . "visitor_logs";

// 2. Handle AdSense Update
if (isset($_POST['update_adsense'])) {
    $new_id = $conn->real_escape_string($_POST['adsense_id']);
    $conn->query("UPDATE $settings_table SET setting_value = '$new_id' WHERE setting_key = 'adsense_id'");
    $msg = "AdSense ID successfully updated.";
}

// 3. Handle Single Log Deletion
if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM $logs_table WHERE id = $del_id");
    header("Location: dashboard.php");
    exit;
}

// 4. Fetch AdSense ID & Stats
$ads_res = $conn->query("SELECT setting_value FROM $settings_table WHERE setting_key = 'adsense_id'");
$current_adsense = ($ads_res && $ads_res->num_rows > 0) ? $ads_res->fetch_assoc()['setting_value'] : '';

$total_hits = $conn->query("SELECT COUNT(*) as total FROM $logs_table")->fetch_assoc()['total'];
$unique_ips = $conn->query("SELECT COUNT(DISTINCT ip_address) as unique_ips FROM $logs_table")->fetch_assoc()['unique_ips'];

// 5. Search/Filter Logic for IP Logs
$search = $_GET['search'] ?? '';
$where_clause = !empty($search) ? "WHERE ip_address LIKE '%$search%' OR city LIKE '%$search%' OR country LIKE '%$search%'" : "";
$logs = $conn->query("SELECT * FROM $logs_table $where_clause ORDER BY visit_time DESC LIMIT 100");
?>

<main style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px;">
        <div>
            <h2 style="margin:0; font-weight:400; color: var(--md-sys-color-primary);">Dashboard</h2>
            <div style="font-size: 0.85rem; opacity: 0.7;">System Overview & Visitor Tracking</div>
        </div>
        <a href="logout.php" style="background: #F9DEDC; color: #B3261E; text-decoration: none; padding: 10px 24px; border-radius: 100px; font-weight: 500; display: flex; align-items: center; gap: 8px;">
            <span class="material-symbols-outlined" style="font-size: 18px;">logout</span> Logout
        </a>
    </div>

    <section style="background: var(--md-sys-color-secondary-container); padding: 24px; border-radius: 24px; margin-bottom: 32px; border: 1px solid var(--md-sys-color-outline-variant);">
        <h3 style="margin-top:0; font-weight:500; display:flex; align-items:center; gap:12px;">
            <span class="material-symbols-outlined">ads_click</span> Google AdSense Configuration
        </h3>
        <form method="POST" style="display:flex; gap:16px; align-items:flex-end; flex-wrap:wrap;">
            <div style="flex:1; min-width:300px;">
                <label style="font-size:0.75rem; margin-bottom:8px; display:block; font-weight:500;">Publisher ID</label>
                <input type="text" name="adsense_id" value="<?php echo htmlspecialchars($current_adsense); ?>" 
                       placeholder="e.g. ca-pub-123456789"
                       style="width:100%; padding:14px; border-radius:12px; border: 1px solid var(--md-sys-color-outline-variant); background: white; box-sizing: border-box;">
            </div>
            <button type="submit" name="update_adsense" style="background: var(--md-sys-color-primary); color:white; border:none; padding:15px 32px; border-radius:100px; cursor:pointer; font-weight: 500;">
                Update ID
            </button>
        </form>
        <?php if(isset($msg)) echo "<p style='color: #1D6B1D; font-size:0.85rem; margin-top:12px; font-weight:500;'>✅ $msg</p>"; ?>
    </section>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; margin-bottom: 32px;">
        <div style="background: white; padding: 24px; border-radius: 20px; border: 1px solid var(--md-sys-color-outline-variant);">
            <div style="font-size: 0.75rem; color: var(--md-sys-color-primary); font-weight: 600; letter-spacing: 0.5px;">TOTAL HITS</div>
            <div style="font-size: 2.2rem; margin-top: 8px;"><?php echo number_format($total_hits); ?></div>
        </div>
        <div style="background: #D3E4FF; padding: 24px; border-radius: 20px; color: #001D36;">
            <div style="font-size: 0.75rem; font-weight: 600; letter-spacing: 0.5px;">UNIQUE VISITORS</div>
            <div style="font-size: 2.2rem; margin-top: 8px;"><?php echo number_format($unique_ips); ?></div>
        </div>
    </div>

    <section style="background: var(--md-sys-color-surface-container); padding: 28px; border-radius: 28px; border: 1px solid var(--md-sys-color-outline-variant);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
            <h3 style="margin:0; font-weight:500;">Visitor Activity Logs</h3>
            <form method="GET" style="display:flex; gap:8px;">
                <input type="text" name="search" placeholder="Filter by IP or City..." value="<?php echo htmlspecialchars($search); ?>" 
                       style="padding:10px 20px; border-radius:100px; border:1px solid var(--md-sys-color-outline-variant); min-width: 200px;">
                <button type="submit" style="background: var(--md-sys-color-primary); color:white; border:none; padding: 10px 16px; border-radius:100px; cursor: pointer;">
                    <span class="material-symbols-outlined" style="font-size: 20px;">search</span>
                </button>
            </form>
        </div>

        <div style="overflow-x: auto;">
            <table style="width:100%; border-collapse: collapse; min-width: 800px;">
                <thead>
                    <tr style="text-align:left; border-bottom: 2px solid var(--md-sys-color-outline-variant); font-size:0.8rem; color: var(--md-sys-color-primary);">
                        <th style="padding:16px;">IP / TIMESTAMP</th>
                        <th style="padding:16px;">LOCATION (CITY/COUNTRY)</th>
                        <th style="padding:16px;">ISP / ORGANIZATION</th>
                        <th style="padding:16px; text-align: center;">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($logs->num_rows > 0): ?>
                        <?php while($row = $logs->fetch_assoc()): ?>
                        <tr style="border-bottom: 1px solid var(--md-sys-color-outline-variant);">
                            <td style="padding:16px;">
                                <div style="font-weight:600; color: #1D192B;"><?php echo $row['ip_address']; ?></div>
                                <div style="font-size:0.75rem; opacity:0.6; margin-top:4px;">
                                    <?php echo date('M d, Y • H:i', strtotime($row['visit_time'])); ?>
                                </div>
                            </td>
                            <td style="padding:16px; font-size:0.9rem;">
                                <strong><?php echo $row['city'] ?: 'N/A'; ?></strong>, <?php echo $row['country']; ?>
                            </td>
                            <td style="padding:16px; font-size:0.8rem; opacity: 0.8;">
                                <?php echo $row['org'] ?: 'Unknown Provider'; ?>
                            </td>
                            <td style="padding:16px; text-align: center;">
                                <a href="dashboard.php?delete_id=<?php echo $row['id']; ?>" 
                                   onclick="return confirm('Permanently delete this entry?')" 
                                   style="color: var(--md-sys-color-error); text-decoration: none;">
                                    <span class="material-symbols-outlined">delete</span>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="padding: 40px; text-align: center; opacity: 0.5;">No visitor data found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php 
include 'rightbar.php'; 
include 'footer.php'; 
?>