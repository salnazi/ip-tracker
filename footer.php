<?php
/**
 * Author : Salim Nazir / JA Square
 * Logic : M3 Footer with Dynamic AdSense and Global Scripting
 * Updated: 2026-01-02
 */

// Fetch Dynamic AdSense ID from the settings table (Shared logic)
$settings_table = $table_prefix . "settings";
$ads_res = $conn->query("SELECT setting_value FROM $settings_table WHERE setting_key = 'adsense_id'");
$footer_adsense_id = ($ads_res && $ads_res->num_rows > 0) 
                     ? $ads_res->fetch_assoc()['setting_value'] 
                     : 'ca-pub-YOUR_ID';
?>

</div> <div class="ad-footer-wrapper" style="width: 100%; display: flex; flex-direction: column; align-items: center; padding: 40px 0; border-top: 1px solid var(--md-sys-color-outline-variant); background: var(--md-sys-color-surface);">
    <span style="font-size: 10px; color: #999; text-transform: uppercase; margin-bottom: 8px; letter-spacing: 1px;">Advertisement</span>
    <ins class="adsbygoogle"
         style="display:inline-block;width:970px;height:90px"
         data-ad-client="<?php echo $footer_adsense_id; ?>"
         data-ad-slot="6039880806"></ins>
</div>

<footer style="background: var(--md-sys-color-surface-container); padding: 60px 24px 30px 24px; color: var(--md-sys-color-on-surface);">
    <div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; text-align: left;">
        
        <div>
            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px;">
                <span class="material-symbols-outlined" style="color: var(--md-sys-color-primary);">shield_with_heart</span>
                <h3 style="margin: 0; color: var(--md-sys-color-primary); font-weight: 500;">JA Square</h3>
            </div>
            <p style="font-size: 0.85rem; line-height: 1.6; opacity: 0.8;">
                Providing secure IP lookup and geolocation diagnostics. 
                Part of the JA Square Marketplace ecosystem.
            </p>
        </div>

        <div>
            <h4 style="margin-top: 0; font-size: 1rem; font-weight: 500; margin-bottom: 20px;">Navigation</h4>
            <ul style="list-style: none; padding: 0; font-size: 0.85rem; line-height: 2.2;">
                <li><a href="index.php" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 8px;"><span class="material-symbols-outlined" style="font-size:18px">home</span> Home</a></li>
                <li><a href="admin.php" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 8px;"><span class="material-symbols-outlined" style="font-size:18px">admin_panel_settings</span> Admin Panel</a></li>
                <!--<li><a href="db_setup.php" style="text-decoration: none; color: inherit; display: flex; align-items: center; gap: 8px; color: #B3261E;"><span class="material-symbols-outlined" style="font-size:18px">restart_alt</span> Reset Database</a></li>-->
            </ul>
        </div>

        <div>
            <h4 style="margin-top: 0; font-size: 1rem; font-weight: 500; margin-bottom: 20px;">Support</h4>
            <p style="font-size: 0.85rem; line-height: 1.8; opacity: 0.8;">
                <strong>Contact:</strong> salnazi@gmail.com<br>
                <strong>Network:</strong> jafmarketplace.in<br>
                <strong>Location:</strong> Tamil Nadu, India
            </p>
        </div>
    </div>

    <div style="max-width: 1200px; margin: 40px auto 0; padding-top: 24px; border-top: 1px solid var(--md-sys-color-outline-variant); text-align: center; font-size: 0.8rem; opacity: 0.7;">
        <p>&copy; <?php echo date('Y'); ?> <strong>JA Square Marketplace</strong></p>
    </div>
</footer>

<!--<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=<?php echo $footer_adsense_id; ?>" crossorigin="anonymous"></script>-->
<script>
    (adsbygoogle = window.adsbygoogle || []).push({});
</script>

</body>
</html>