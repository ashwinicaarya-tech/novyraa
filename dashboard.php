<?php
/**
 * Dashboard Page
 * Authenticated user dashboard
 */

session_start();
require_once('include/common.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    redirect('index.php');
}

$page_title = 'Dashboard - Novyraa';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet"/>
    <link href="css/aos.css" rel="stylesheet"/>
    <link href="css/swiper-bundle.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="css/all.min.css"/>
    <link rel="stylesheet" href="css/magnific-popup.css"/>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<div id="dashboard" style="display: flex; min-height: 100vh;">
    <!-- Sidebar -->
    <div class="db-sidebar" id="dbSidebar" style="width: 250px; background: var(--sf); padding: 20px;">
        <div class="db-logo" style="margin-bottom: 30px;">
            <div class="logo-i"><i class="fa-solid fa-layer-group"></i></div>
            <span>Novyraa</span>
        </div>
        <div class="db-nav">
            <div class="db-nav-section">Main</div>
            <button class="db-nl active" onclick="dbNav('overview',this)" style="width: 100%; text-align: left; padding: 10px; margin: 5px 0; background: none; border: none; cursor: pointer;">
                <i class="fa-solid fa-gauge-high"></i> Overview
            </button>
            <button class="db-nl" onclick="dbNav('agents',this)" style="width: 100%; text-align: left; padding: 10px; margin: 5px 0; background: none; border: none; cursor: pointer;">
                <i class="fa-solid fa-robot"></i> AI Agents <span class="db-badge">4</span>
            </button>
            <button class="db-nl" onclick="dbNav('settings',this)" style="width: 100%; text-align: left; padding: 10px; margin: 5px 0; background: none; border: none; cursor: pointer;">
                <i class="fa-solid fa-gear"></i> Settings
            </button>
        </div>
        <div class="db-bottom" style="margin-top: 30px;">
            <button class="db-nl" onclick="location.href='logout.php'" style="width: 100%; text-align: left; padding: 10px; background: none; border: none; cursor: pointer; color: #f87171;">
                <i class="fa-solid fa-right-from-bracket"></i> Log Out
            </button>
        </div>
    </div>

    <!-- Main Content -->
    <div style="flex: 1; padding: 30px;">
        <div style="max-width: 1200px;">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
            <p style="color: var(--tx2); margin-top: 10px;">Here's your Novyraa dashboard overview.</p>
            
            <div style="background: var(--sf); border: 1px solid var(--bd); border-radius: 12px; padding: 24px; margin-top: 20px;">
                <h3>Dashboard Statistics</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
                    <div style="background: var(--bg2); padding: 20px; border-radius: 12px;">
                        <div style="color: var(--tx3); font-size: 0.875rem; margin-bottom: 10px;">Total Conversations</div>
                        <div style="font-size: 1.8rem; font-weight: 700; color: var(--pur);">24.8K</div>
                        <div style="color: #34d399; font-size: 0.875rem; margin-top: 5px;">↑ 18.4%</div>
                    </div>
                    <div style="background: var(--bg2); padding: 20px; border-radius: 12px;">
                        <div style="color: var(--tx3); font-size: 0.875rem; margin-bottom: 10px;">Resolution Rate</div>
                        <div style="font-size: 1.8rem; font-weight: 700; color: #34d399;">98.2%</div>
                        <div style="color: #34d399; font-size: 0.875rem; margin-top: 5px;">↑ 3.1%</div>
                    </div>
                    <div style="background: var(--bg2); padding: 20px; border-radius: 12px;">
                        <div style="color: var(--tx3); font-size: 0.875rem; margin-bottom: 10px;">Cost Saved</div>
                        <div style="font-size: 1.8rem; font-weight: 700; color: #fbbf24;">$18.2K</div>
                        <div style="color: #34d399; font-size: 0.875rem; margin-top: 5px;">↑ 31%</div>
                    </div>
                </div>
            </div>

            <div style="background: var(--sf); border: 1px solid var(--bd); border-radius: 12px; padding: 24px; margin-top: 20px;">
                <h3>Your Profile</h3>
                <p style="margin-top: 10px;">
                    <strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['user_name']); ?><br>
                    <strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['user_email']); ?><br>
                    <strong>Member Since:</strong> <?php echo date('F j, Y'); ?>
                </p>
                <button onclick="location.href='logout.php'" style="margin-top: 20px; padding: 10px 20px; background: #f87171; color: white; border: none; border-radius: 8px; cursor: pointer;">
                    Logout
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>
