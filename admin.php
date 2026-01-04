<?php 
/**
 * Author : Salim Nazir / JA Square
 * Module : Admin Dashboard (M3)
 * Logic  : DB-Driven Login + AdSense Control + IP Tracking
 * Updated: 2026-01-02
 */
include 'header.php'; 

$settings_table = $table_prefix . "settings";
$full_table_name = $table_prefix . "visitor_logs";

// 1. Fetch Credentials from DB (Securely mapped)
$creds = [];
$auth_query = $conn->query("SELECT setting_key, setting_value FROM $settings_table WHERE setting_key IN ('admin_user', 'admin_pass')");

if ($auth_query && $auth_query->num_rows > 0) {
    while($row = $auth_query->fetch_assoc()) {
        $creds[$row['setting_key']] = $row['setting_value'];
    }
}

// 2. Handle Login Action
if (isset($_POST['login'])) {
    $input_user = trim($_POST['username'] ?? '');
    $input_pass = trim($_POST['password'] ?? '');

    $db_user = $creds['admin_user'] ?? '';
    $db_pass = $creds['admin_pass'] ?? '';

    if (!empty($db_user) && $input_user === $db_user && password_verify($input_pass, $db_pass)) {
        session_regenerate_id(true); // Security: Refresh session ID
        $_SESSION['authenticated'] = true;
        echo "<script>window.location.href='admin.php';</script>"; // Self-redirect to load Dashboard View
        exit;
    } else {
        $error = "Invalid credentials. Please try again.";
    }
}

// 3. Handle Logout
if (isset($_GET['logout'])) {
    unset($_SESSION['authenticated']);
    session_destroy();
    header("Location: admin.php");
    exit;
}

// ---------------------------------------------------------
// VIEW A: LOGIN SCREEN
// ---------------------------------------------------------
if (!isset($_SESSION['authenticated'])): ?>
    <main style="display: flex; flex-direction: column; justify-content: center; align-items: center; min-height: 70vh; padding: 20px;">
        <div style="background: var(--md-sys-color-primary-container); color: var(--md-sys-color-on-primary-container); padding: 16px 24px; border-radius: 16px; margin-bottom: 24px; font-size: 0.85rem; border: 1px dashed var(--md-sys-color-primary); text-align: center; max-width: 400px;">
            <strong style="display: block; margin-bottom: 4px;">System Access:</strong>
            User: <code>admin</code> | Pass: <code>admin123</code>
        </div>

        <div style="background: var(--md-sys-color-surface-container); padding: 40px; border-radius: 28px; width: 100%; max-width: 400px; box-shadow: var(--md-sys-elevation-3);">
            <div style="text-align: center; margin-bottom: 32px;">
                <div style="background: var(--md-sys-color-primary); color: white; width: 64px; height: 64px; border-radius: 16px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 16px;">
                    <span class="material-symbols-outlined" style="font-size: 36px;">admin_panel_settings</span>
                </div>
                <h2 style="margin: 0; font-weight: 500; color: var(--md-sys-color-on-surface);">Admin Portal</h2>
            </div>

            <?php if(isset($error)): ?>
                <div style="background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); padding: 12px; border-radius: 12px; margin-bottom: 24px; font-size: 0.85rem; text-align: center; border: 1px solid var(--md-sys-color-error);">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div style="margin-bottom: 20px;">
                    <label style="display:block; font-size: 0.8rem; margin-left: 12px; margin-bottom: 4px; color: var(--md-sys-color-primary);">Username</label>
                    <input type="text" name="username" placeholder="Enter username" required style="width: 100%; padding: 16px; border-radius: 12px; border: 1px solid var(--md-sys-color-outline); box-sizing: border-box; background: var(--md-sys-color-surface);">
                </div>
                <div style="margin-bottom: 32px;">
                    <label style="display:block; font-size: 0.8rem; margin-left: 12px; margin-bottom: 4px; color: var(--md-sys-color-primary);">Password</label>
                    <input type="password" name="password" placeholder="Enter password" required style="width: 100%; padding: 16px; border-radius: 12px; border: 1px solid var(--md-sys-color-outline); box-sizing: border-box; background: var(--md-sys-color-surface);">
                </div>
                <button type="submit" name="login" style="width: 100%; background: var(--md-sys-color-primary); color: var(--md-sys-color-on-primary); border: none; padding: 18px; border-radius: 100px; font-weight: 500; cursor: pointer; font-size: 1rem;">
                    Sign In to Dashboard
                </button>
            </form>
        </div>
    </main>

<?php else: 
// ---------------------------------------------------------
// VIEW B: DASHBOARD (AdSense & IP Control)
// ---------------------------------------------------------
    
    // Handle AdSense Update (Prepared Statement)
    if (isset($_POST['update_adsense'])) {
        $new_id = trim($_POST['adsense_id']);
        $stmt = $conn->prepare("UPDATE $settings_table SET setting_value = ? WHERE setting_key = 'adsense_id'");
        $stmt->bind_param("s", $new_id);
        if($stmt->execute()) {
            $msg = "AdSense Publisher ID updated successfully.";
        }
        $stmt->close();
    }

    // Handle Delete Log
    if (isset($_GET['delete_id'])) {
        $del_id = intval($_GET['delete_id']);
        $conn->query("DELETE FROM $full_table_name WHERE id = $del_id");
        echo "<script>window.location.href='admin.php';</script>";
        exit;
    }

    // Fetch Current Settings
    $ads_res = $conn->query("SELECT setting_value FROM $settings_table WHERE setting_key = 'adsense_id'");
    $adsense_id = ($ads_res && $ads_res->num_rows > 0) ? $ads_res->fetch_assoc()['setting_value'] : '';

    $stats_visits = $conn->query("SELECT COUNT(*) as total FROM $full_table_name")->fetch_assoc()['total'];
    $stats_unique = $conn->query("SELECT COUNT(DISTINCT ip_address) as unique_ips FROM $full_table_name")->fetch_assoc()['unique_ips'];

    $search = $conn->real_escape_string($_GET['search'] ?? '');
    $where = !empty($search) ? "WHERE ip_address LIKE '%$search%' OR city LIKE '%$search%'" : "";
    $logs = $conn->query("SELECT * FROM $full_table_name $where ORDER BY visit_time DESC LIMIT 50");
?>

<main style="max-width: 1200px; margin: 0 auto; padding: 24px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; background: var(--md-sys-color-surface-container-high); padding: 24px; border-radius: 24px;">
        <div>
            <h2 style="margin:0; font-weight:500; color: var(--md-sys-color-on-surface);">Control Center</h2>
            <small style="color: var(--md-sys-color-primary); font-weight: 500;">Active Session: <?php echo htmlspecialchars($creds['admin_user']); ?></small>
        </div>
        <a href="admin.php?logout=1" onclick="return confirm('Log out of system?')" style="background: var(--md-sys-color-error-container); color: var(--md-sys-color-on-error-container); text-decoration: none; padding: 12px 24px; border-radius: 100px; font-size: 0.9rem; display: flex; align-items: center; gap: 8px; font-weight: 500;">
            <span class="material-symbols-outlined" style="font-size: 20px;">logout</span> Logout
        </a>
    </div>

    <div style="background: var(--md-sys-color-secondary-container); color: var(--md-sys-color-on-secondary-container); padding: 32px; border-radius: 28px; margin-bottom: 32px; border: 1px solid var(--md-sys-color-outline-variant);">
        <h3 style="margin-top:0; font-weight:500; display:flex; align-items:center; gap:12px; margin-bottom: 20px;">
            <span class="material-symbols-outlined">ads_click</span> Google AdSense Settings
        </h3>
        <form method="POST" style="display:flex; gap:16px; align-items:flex-end; flex-wrap:wrap;">
            <div style="flex:1; min-width:280px;">
                <label style="font-size:0.75rem; margin-bottom:8px; display:block; font-weight: 600;">Publisher ID</label>
                <input type="text" name="adsense_id" readonly value="<?php echo htmlspecialchars($adsense_id); ?>" 
                       style="width:100%; padding:14px; border-radius:12px; border:1px solid var(--md-sys-color-outline); background: var(--md-sys-color-surface);">
            </div>
            <button type="submit" name="update_adsense" style="background: var(--md-sys-color-primary); color: white; border:none; padding:16px 32px; border-radius:100px; cursor:pointer; font-weight: 500;">Apply Changes</button>
        </form>
        <?php if(isset($msg)) echo "<p style='color: var(--md-sys-color-primary); font-size:0.85rem; margin-top:16px; font-weight: 500;'>✅ $msg</p>"; ?>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; margin-bottom: 32px;">
        <div style="background: var(--md-sys-color-surface-container-lowest); padding: 24px; border-radius: 24px; border: 1px solid var(--md-sys-color-outline-variant); text-align: center;">
            <div style="font-size: 0.75rem; font-weight: 600; color: var(--md-sys-color-outline);">TOTAL TRAFFIC</div>
            <div style="font-size: 2.5rem; font-weight: 400; color: var(--md-sys-color-primary);"><?php echo number_format($stats_visits); ?></div>
        </div>
        <div style="background: var(--md-sys-color-primary-container); padding: 24px; border-radius: 24px; text-align: center; color: var(--md-sys-color-on-primary-container);">
            <div style="font-size: 0.75rem; font-weight: 600; opacity: 0.8;">UNIQUE VISITORS</div>
            <div style="font-size: 2.5rem; font-weight: 400;"><?php echo number_format($stats_unique); ?></div>
        </div>
    </div>

    <div style="background: var(--md-sys-color-surface-container); padding: 32px; border-radius: 28px; border: 1px solid var(--md-sys-color-outline-variant);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
            <h3 style="margin:0; font-weight:500;">Visitor Intelligence</h3>
            <form method="GET" style="display:flex; gap:12px;">
                <input type="text" name="search" placeholder="Search IP or City..." value="<?php echo htmlspecialchars($search); ?>" style="padding:12px 24px; border-radius:100px; border:1px solid var(--md-sys-color-outline); min-width: 260px;">
                <button type="submit" style="background: var(--md-sys-color-primary); color:white; border:none; padding:0 24px; border-radius:100px; cursor: pointer;">
                    <span class="material-symbols-outlined">search</span>
                </button>
            </form>
        </div>
        
        <div style="overflow-x: auto;">
            <table style="width:100%; border-collapse: collapse; min-width: 600px;">
                <thead>
                    <tr style="text-align:left; border-bottom: 2px solid var(--md-sys-color-outline-variant); color: var(--md-sys-color-outline); font-size:0.8rem;">
                        <th style="padding:16px;">NETWORK / ACCESS TIME</th>
                        <th style="padding:16px;">LOCATION DATA</th>
                        <th style="padding:16px; text-align: center;">MANAGE</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $logs->fetch_assoc()): ?>
                    <tr style="border-bottom: 1px solid var(--md-sys-color-outline-variant); transition: background 0.2s;" onmouseover="this.style.background='var(--md-sys-color-surface-container-high)'" onmouseout="this.style.background='transparent'">
                        <td style="padding:16px;">
                            <div style="font-weight:600; color:var(--md-sys-color-primary); font-family: monospace; font-size: 1rem;"><?php echo $row['ip_address']; ?></div>
                            <div style="font-size:0.75rem; opacity:0.6; margin-top: 4px;"><?php echo date('H:i:s, d M Y', strtotime($row['visit_time'])); ?></div>
                        </td>
                        <td style="padding:16px; font-size:0.9rem;">
                            <span style="font-weight: 500;"><?php echo $row['city']; ?></span>, <?php echo $row['country']; ?>
                        </td>
                        <td style="padding:16px; text-align: center;">
                            <a href="admin.php?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Permanently delete this entry?')" style="color:var(--md-sys-color-error); text-decoration: none;">
                                <span class="material-symbols-outlined" style="font-size: 22px;">delete_sweep</span>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php endif; ?>

<?php include 'rightbar.php'; include 'footer.php'; ?>