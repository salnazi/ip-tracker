<?php
/**
 * Author : Salim Nazir / JA Square
 * Module : JA Square IP Scrapper
 * Logic : M3 Sidebar with Dynamic AdSense Integration
 * Updated: 2026-01-02
 */

// Fetch Dynamic AdSense ID from the settings table
$settings_table = $table_prefix . "settings";
$side_ads_res = $conn->query("SELECT setting_value FROM $settings_table WHERE setting_key = 'adsense_id'");
$side_adsense_id = ($side_ads_res && $side_ads_res->num_rows > 0) 
                   ? $side_ads_res->fetch_assoc()['setting_value'] 
                   : 'ca-pub-YOUR_ID';
?>

<aside class="rightbar" style="display: flex; flex-direction: column; gap: 24px;">
    
    <div style="background: var(--md-sys-color-surface-container); padding: 20px; border-radius: 24px; border: 1px solid var(--md-sys-color-outline-variant); text-align: center;">
        <div style="display: flex; align-items: center; justify-content: center; gap: 6px; margin-bottom: 16px;">
            <span class="material-symbols-outlined" style="font-size: 14px; color: #777;">info</span>
            <span style="font-size: 0.65rem; color: #777; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 500;">Sponsored</span>
        </div>
        
        <div style="min-height: 600px; background: rgba(0,0,0,0.02); border-radius: 12px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
            
            <!-- SIDE_SLOT -->
            <ins class="adsbygoogle"
                 style="display:block"
                 data-ad-client="<?php echo $side_adsense_id; ?>"
                 data-ad-slot="8164670631"
                 data-ad-format="auto"
                 data-full-width-responsive="true"></ins>
            <!--<script>
                 (adsbygoogle = window.adsbygoogle || []).push({});
            </script>-->
        </div>
    </div>

    <div style="background: var(--md-sys-color-secondary-container); padding: 24px; border-radius: 24px; color: var(--md-sys-color-on-secondary-container);">
        <h4 style="margin: 0 0 12px 0; font-weight: 500; display: flex; align-items: center; gap: 8px;">
            <span class="material-symbols-outlined">security</span>
            Your Privacy
        </h4>
        <p style="font-size: 0.8rem; margin: 0; line-height: 1.5; opacity: 0.9;">
            We only use your IP to provide geolocation data. No personal files or browser history are ever accessed or stored.
        </p>
    </div>

</aside>