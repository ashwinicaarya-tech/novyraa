<?php
/**
 * How It Works Page
 * Step-by-step process guide
 */

session_start();
require_once('include/common.php');

$page_title = 'How It Works - Novyraa';
require_once('include/header.php');
?>

<!-- How It Works Section -->
<?php require_once('include/how_it_works.php'); ?>

<?php require_once('include/features.php'); ?>

<?php require_once('include/integrations.php'); ?>

<?php require_once('include/cta.php'); ?>

<?php require_once('include/footer.php'); ?>
