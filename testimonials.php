<?php
/**
 * Testimonials Page
 * Customer success stories
 */

session_start();
require_once('include/common.php');

$page_title = 'Testimonials - Novyraa';
require_once('include/header.php');
?>

<!-- Testimonials Section -->
<?php require_once('include/testimonials.php'); ?>

<?php require_once('include/cta.php'); ?>

<?php require_once('include/footer.php'); ?>
