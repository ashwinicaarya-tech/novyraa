<?php
/**
 * Features Page
 * Displays all product features
 */

session_start();
require_once('include/common.php');

$page_title = 'Features - Novyraa';
require_once('include/header.php');
?>

<!-- Features Section -->
<?php require_once('include/problem.php'); ?>

<?php require_once('include/features.php'); ?>

<?php require_once('include/how_it_works.php'); ?>

<?php require_once('include/cta.php'); ?>

<?php require_once('include/footer.php'); ?>
