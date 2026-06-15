<?php
/**
 * Pricing Page
 * Displays pricing plans
 */

session_start();
require_once('include/common.php');

$page_title = 'Pricing - Novyraa';
require_once('include/header.php');
?>

<!-- Pricing Section -->
<?php require_once('include/pricing.php'); ?>

<?php require_once('include/faq.php'); ?>

<?php require_once('include/testimonials.php'); ?>

<?php require_once('include/cta.php'); ?>

<?php require_once('include/footer.php'); ?>
