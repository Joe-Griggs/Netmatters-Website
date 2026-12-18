<?php
require_once realpath(__DIR__ . "/vendor/autoload.php");
use Dotenv\Dotenv;
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$pdo = require __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $statement = $pdo->prepare(
        'INSERT INTO enquiries
            (name, company, email, phone, message, marketing_consent)
         VALUES
            (:name, :company, :email, :phone, :message, :marketing_consent)'
    );

    $statement->execute([
        'name' => trim($_POST['name']),
        'company' => trim($_POST['company'] ?? ''),
        'email' => trim($_POST['email']),
        'phone' => trim($_POST['phone']),
        'message' => trim($_POST['message']),
        'marketing_consent' => isset($_POST['consent']) ? 1 : 0,
    ]);
}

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