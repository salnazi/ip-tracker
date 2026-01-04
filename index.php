<?php 
include 'header.php'; 

/**
 * Logic: Detect IP and Geo Data
 * Uses the table prefix and connection from db_connect.php
 */
$user_ip = $_SERVER['REMOTE_ADDR'];
if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $user_ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
}

// Fetch Geo Data from ipinfo.io
$details = json_decode(file_get_contents("https://ipinfo.io/{$user_ip}/json"), true);

// Prepare data (handling empty responses)
$city     = $details['city'] ?? 'Unknown';
$region   = $details['region'] ?? 'Unknown';
$country  = $details['country'] ?? 'Unknown';
$loc      = $details['loc'] ?? '0,0';
$org      = $details['org'] ?? 'N/A';
$postal   = $details['postal'] ?? 'N/A';
$timezone = $details['timezone'] ?? 'UTC';
$ua       = $_SERVER['HTTP_USER_AGENT'];
list($lat,$long) = explode(",",$loc);

// DB Logic: Insert current visit into the prefixed table
$full_table_name = $table_prefix . "visitor_logs";
$stmt = $conn->prepare("INSERT INTO $full_table_name (ip_address, city, region, country, loc, org, postal, timezone, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssssss", $user_ip, $city, $region, $country, $loc, $org, $postal, $timezone, $ua);
$stmt->execute();
?>

<main>
    <div style="background: var(--md-sys-color-surface-container); border-radius: 28px; padding: 40px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); position: relative;">
        <span style="color: var(--md-sys-color-primary); font-weight: 500; letter-spacing: 1px; font-size: 0.85rem;">MY PUBLIC IP ADDRESS</span>
        
        <div style="display: flex; align-items: center; gap: 16px; margin: 12px 0; flex-wrap: wrap;">
            <h1 id="ipText" style="font-size: 3.5rem; margin: 0; font-weight: 400; color: var(--md-sys-color-on-surface);"><?php echo $user_ip; ?></h1>
            
            <button onclick="copyIP()" title="Copy IP Address" style="background: var(--md-sys-color-secondary-container); color: var(--md-sys-color-primary); border: none; width: 48px; height: 48px; border-radius: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: background 0.3s;">
                <span class="material-symbols-outlined" id="copyIcon" style="font-size: 22px;">content_copy</span>
            </button>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 32px;">
            <div class="m3-info-box">
                <small>Location</small>
                <p><strong><?php echo "$city, $region"; ?></strong></p>
            </div>
            <div class="m3-info-box">
                <small>Country</small>
                <p><strong><?php echo $country; ?></strong></p>
            </div>
            <div class="m3-info-box">
                <small>ISP / Organization</small>
                <p><strong><?php echo $org; ?></strong></p>
            </div>
            <div class="m3-info-box">
                <small>Timezone</small>
                <p><strong><?php echo $timezone; ?></strong></p>
            </div>

            <div class="m3-info-box">
                <small>Latitude</small>
                <p><strong><?php echo "$lat"; ?></strong></p>
            </div>
             <div class="m3-info-box">
                <small>Longitude</small>
                <p><strong><?php echo "$long"; ?></strong></p>
            </div>
            <div class="m3-info-box">
                <small>Postal Code</small>
                <p><strong><?php echo $postal; ?></strong></p>
            </div>
            
        </div>
    </div>

    <div id="snackbar" style="visibility: hidden; min-width: 250px; background-color: #322F35; color: #F5EFF7; text-align: center; border-radius: 4px; padding: 14px; position: fixed; z-index: 1001; left: 50%; bottom: 30px; transform: translateX(-50%); font-size: 0.9rem; box-shadow: 0 3px 5px rgba(0,0,0,0.2);">
        IP Address copied to clipboard
    </div>

    <section style="margin-top: 40px;">
        <h3 style="font-weight: 500; margin-bottom: 16px; padding-left: 8px; font-size: 1.2rem;">Recent Lookups</h3>
        <div style="background: var(--md-sys-color-surface-container); border-radius: 24px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.03);">
            <?php
            $history_sql = "SELECT ip_address, city, country, visit_time FROM $full_table_name ORDER BY visit_time DESC LIMIT 5";
            $history_result = $conn->query($history_sql);

            if ($history_result && $history_result->num_rows > 0):
                while($row = $history_result->fetch_assoc()): ?>
                    <div style="display: flex; align-items: center; padding: 16px 24px; border-bottom: 1px solid var(--md-sys-color-outline-variant);">
                        <div style="background: var(--md-sys-color-primary); color: white; width: 42px; height: 42px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 16px;">
                            <span class="material-symbols-outlined" style="font-size: 20px;">location_on</span>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 500; color: var(--md-sys-color-on-surface);"><?php echo $row['ip_address']; ?></div>
                            <small style="color: #666;"><?php echo $row['city'] . ", " . $row['country']; ?></small>
                        </div>
                        <div style="text-align: right; font-size: 0.8rem; color: #888;">
                            <?php echo date('M d, H:i', strtotime($row['visit_time'])); ?>
                        </div>
                    </div>
                <?php endwhile;
            else: ?>
                <div style="padding: 32px; text-align: center; color: #888; font-style: italic;">No recent activity logged.</div>
            <?php endif; ?>
        </div>
    </section>
</main>

<style>
    .m3-info-box { 
        border-left: 4px solid var(--md-sys-color-primary); 
        padding-left: 16px; 
        transition: transform 0.2s ease;
    }
    .m3-info-box:hover { transform: translateX(5px); }
    .m3-info-box small { 
        color: var(--md-sys-color-primary); 
        text-transform: uppercase; 
        font-size: 0.7rem; 
        font-weight: 500;
        letter-spacing: 0.5px;
    }
    .m3-info-box p { margin: 4px 0 0 0; color: var(--md-sys-color-on-surface); font-size: 1rem; }
    
    @media (max-width: 600px) {
        h1 { font-size: 2.2rem !important; }
        div[style*="padding: 40px"] { padding: 24px !important; }
        div[style*="grid-template-columns: 1fr 1fr"] { grid-template-columns: 1fr !important; }
    }
</style>

<script>
function copyIP() {
    const ipText = document.getElementById("ipText").innerText.trim();
    const icon = document.getElementById("copyIcon");
    const snackbar = document.getElementById("snackbar");

    navigator.clipboard.writeText(ipText).then(() => {
        // Change icon to checkmark
        icon.innerText = "check";
        
        // Show Snackbar
        snackbar.style.visibility = "visible";
        snackbar.style.bottom = "30px";
        snackbar.style.opacity = "1";

        setTimeout(() => { 
            snackbar.style.visibility = "hidden"; 
            icon.innerText = "content_copy";
        }, 3000);
    });
}
</script>

<?php 
include 'rightbar.php'; 
include 'footer.php'; 
?>