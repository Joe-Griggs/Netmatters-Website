<?php
require_once realpath(__DIR__ . "/vendor/autoload.php");
use Dotenv\Dotenv;

$isLocal = strcasecmp($_SERVER['SERVER_NAME'] ?? '', 'localhost') === 0;
$envDirectory = $isLocal ? __DIR__ : dirname(__DIR__, 2) . '/private';
$envFile = $isLocal ? '.env' : '.env.production';
$dotenv = Dotenv::createImmutable($envDirectory, $envFile);
$dotenv->load();

$pdo = require __DIR__ . '/config/database.php';
?>

<?php require_once 'includes/head.php'; ?>
<?php require_once 'includes/header.php'; ?>
<?php require_once 'includes/sidenav.php'; ?>
<main>
    <?php require_once 'includes/hero.php'; ?>
    <?php require_once 'includes/services.php'; ?>
    <?php require_once 'includes/awards.php'; ?>
    <?php require_once 'includes/info.php'; ?>
    <?php require_once 'includes/news.php'; ?>
    <?php require_once 'includes/clients.php'; ?>
</main>
<?php require_once 'includes/footer.php'; ?>