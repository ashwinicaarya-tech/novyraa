<?php
/**
 * Integrations Page
 * Displays all available integrations
 */

session_start();
require_once('include/common.php');

$page_title = 'Integrations - Novyraa';
require_once('include/header.php');
?>

<!-- Integrations Section -->
<?php require_once('include/integrations.php'); ?>

<?php require_once('include/cta.php'); ?>

<?php require_once('include/footer.php'); ?>
