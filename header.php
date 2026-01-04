<?php 
/**
 * Author : Salim Nazir / JA Square
 * Module : JA Square IP Scrapper
 * Logic : M3 Header with Dynamic AdSense Integration
 * Updated: 2026-01-02
 */
include 'db_connect.php'; 

// Fetch Dynamic AdSense ID from the settings table
$settings_table = $table_prefix . "settings";
$adsense_query = $conn->query("SELECT setting_value FROM $settings_table WHERE setting_key = 'adsense_id'");
$db_adsense_id = ($adsense_query && $adsense_query->num_rows > 0) 
                 ? $adsense_query->fetch_assoc()['setting_value'] 
                 : 'ca-pub-YOUR_ID'; // Fallback if table is empty
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>What is my IP? | JA Square Marketplace</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
    
    <style>
        :root {
            /* M3 Color Tokens */
            --md-sys-color-primary: #6750A4;
            --md-sys-color-on-primary: #FFFFFF;
            --md-sys-color-surface: #FEF7FF;
            --md-sys-color-on-surface: #1D1B20;
            --md-sys-color-surface-container: #F3EDF7;
            --md-sys-color-outline-variant: #CAC4D0;
            --md-sys-color-secondary-container: #E8DEF8;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
            background-color: var(--md-sys-color-surface);
            color: var(--md-sys-color-on-surface);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            line-height: 1.5;
        }

        /* Top Ad Space - Dynamic Height */
        .ad-top-wrapper {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            background: #f8f9fa;
            border-bottom: 1px solid var(--md-sys-color-outline-variant);
            padding: 8px 0;
        }
        
        .ad-label {
            font-size: 10px;
            color: #999;
            text-transform: uppercase;
            margin-bottom: 4px;
            letter-spacing: 1px;
        }

        header {
            height: 64px;
            background: var(--md-sys-color-surface-container);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--md-sys-color-on-surface);
        }

        .logo-icon {
            background: var(--md-sys-color-primary);
            color: var(--md-sys-color-on-primary);
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--md-sys-color-on-surface);
            font-size: 0.9rem;
            font-weight: 500;
            opacity: 0.8;
        }

        .nav-links a:hover { opacity: 1; color: var(--md-sys-color-primary); }

        .main-layout {
            display: grid;
            grid-template-columns: 1fr 300px; /* Main content + Ad Sidebar */
            gap: 32px;
            max-width: 1200px;
            margin: 32px auto;
            flex: 1;
            padding: 0 20px;
            width: 100%;
            box-sizing: border-box;
        }

        @media (max-width: 950px) {
            .main-layout { grid-template-columns: 1fr; }
            .nav-links { display: none; } /* Hide nav on mobile for clean look */
        }
    </style>
</head>
<body>



<header>
    <a href="index.php" class="logo-area">
        <div class="logo-icon">
            <span class="material-symbols-outlined" style="font-size: 20px;">lan</span>
        </div>
        <h2 style="font-weight: 500; font-size: 1.25rem; margin: 0;">JA Square <span style="font-weight: 300;">IP Tracker</span></h2>
    </a>

    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="admin.php">Admin</a>
    </nav>
</header>
<div class="ad-top-wrapper">
    <span class="ad-label">Advertisement</span>
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?<?php echo $db_adsense_id; ?>" crossorigin="anonymous"></script>
    <ins class="adsbygoogle"
         style="display:inline-block;width:728px;height:90px"
         data-ad-client="<?php echo $db_adsense_id; ?>"
         data-ad-slot="5865794441"></ins>
</div>
<div class="main-layout">