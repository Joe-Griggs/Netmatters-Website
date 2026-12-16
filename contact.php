<?php
require_once realpath(__DIR__ . "/vendor/autoload.php");
use Dotenv\Dotenv;
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$pdo = require __DIR__ . '/config/database.php';
?>

<?php
$pageTitle = 'Contact Us | Netmatters';
$pageBodyId = 'page-top';
$includeSplideStylesheet = false;
$contactPage = true;
?>

<?php require_once 'includes/head.php'; ?>
<?php require_once 'includes/header.php'; ?>
<?php require_once 'includes/sidenav.php'; ?>
<?php require_once 'includes/contactCards.php'; ?>
<?php require_once 'includes/contactForm.php'; ?>
<?php require_once 'includes/footer.php'; ?>