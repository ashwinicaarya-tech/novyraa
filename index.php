<?php

/**
 * Novyraa - Main Landing Page
 * Combines all sections for the landing page
 */

// Start session
session_start();

// Include common functions
require_once('include/common.php');

// Set page title
$page_title = 'Novyraa — AI Tools That Grow Your Business | Rise with AI';

// Include header
require_once('include/header.php');
?>

<!-- Main Content Sections -->

<?php require_once('include/hero.php'); ?>

<?php //require_once('include/proof.php'); 
?>
<?php require_once('include/features.php'); ?>

<?php require_once('include/ai-services.php'); ?>

<?php require_once('include/how_it_works.php'); ?>

<?php require_once('include/testimonials.php'); ?>

<?php require_once('include/blog.php'); ?>

<?php //require_once('include/faq.php'); 
?>

<!-- Dashboard Section (Hidden by default) -->
<div id="dashboard">
    <!-- Sidebar -->
    <div class="db-sidebar" id="dbSidebar">
        <div class="db-logo">
            <div class="logo-i"><i class="fa-solid fa-layer-group"></i></div>
            <span>Novyraa</span>
        </div>
        <div class="db-nav">
            <div class="db-nav-section">Main</div>
            <button class="db-nl active" onclick="dbNav('overview',this)"><i class="fa-solid fa-gauge-high"></i> Overview</button>
            <button class="db-nl" onclick="dbNav('agents',this)"><i class="fa-solid fa-robot"></i> AI Agents <span class="db-badge">4</span></button>
            <button class="db-nl" onclick="dbNav('chat',this)"><i class="fa-regular fa-comments"></i> AI Chat <span class="db-badge" style="background:#34d399">Live</span></button>
            <button class="db-nl" onclick="dbNav('analytics',this)"><i class="fa-solid fa-chart-line"></i> Analytics</button>
            <button class="db-nl" onclick="dbNav('automations',this)"><i class="fa-solid fa-bolt"></i> Automations</button>
            <div class="db-nav-section">Workspace</div>
            <button class="db-nl" onclick="dbNav('integrations',this)"><i class="fa-solid fa-plug"></i> Integrations</button>
            <button class="db-nl" onclick="dbNav('settings',this)"><i class="fa-solid fa-gear"></i> Settings</button>
        </div>
        <div class="db-bottom">
            <button class="db-nl" onclick="doLogout()" style="color:#f87171"><i class="fa-solid fa-right-from-bracket"></i> Log Out</button>
        </div>
    </div>

    <!-- Top bar -->
    <div class="db-top">
        <button class="boc d-lg-none me-2 px-2 py-2" style="border-radius:10px;width:38px;height:38px" onclick="document.getElementById('dbSidebar').classList.toggle('mob-open')">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="db-top-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Search agents, conversations...">
        </div>
        <div class="ms-auto d-flex align-items-center gap-3">
            <button class="boc d-flex align-items-center justify-content-center" id="dbThBtn" style="width:38px;height:38px;padding:0;border-radius:12px" onclick="toggleTheme()">
                <i class="fa-solid fa-sun" id="dbSunI" style="display:none"></i>
                <i class="fa-solid fa-moon" id="dbMoonI"></i>
            </button>
            <div style="position:relative" id="notifWrap">
                <button class="boc d-flex align-items-center justify-content-center" id="bellBtn" style="width:38px;height:38px;padding:0;border-radius:12px" onclick="toggleNotif(event)">
                    <i class="fa-regular fa-bell"></i>
                </button>
                <span id="notifBadge" style="position:absolute;top:5px;right:5px;width:9px;height:9px;border-radius:50%;background:#f87171;border:2px solid var(--bg)"></span>
            </div>
            <div style="position:relative" id="profileWrap">
                <div class="db-user-pill" id="userPill" onclick="toggleProfile(event)">
                    <div class="db-avatar" id="userAvatar">U</div>
                    <div class="d-none d-md-block">
                        <div style="font-size:.85rem;font-weight:600;line-height:1.2" id="userName">User</div>
                        <div style="font-size:.72rem;color:var(--tx3)" id="userPlan">Pro Plan</div>
                    </div>
                    <i class="fa-solid fa-chevron-down fa-xs" id="profileChevron" style="color:var(--tx3);margin-left:2px;transition:.3s"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="db-main">
        <div class="db-content">
            <!-- Dashboard sections would go here -->
            <div class="db-section active" id="sec-overview">
                <h4 style="font-size:1.4rem;font-weight:700;margin-bottom:4px">Dashboard Overview</h4>
                <p style="font-size:.875rem;color:var(--tx3)">Welcome to your Novyraa dashboard. Content coming soon.</p>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer (which closes HTML tags)
require_once('include/footer.php');
?>