<?php
require_once realpath(__DIR__ . "/vendor/autoload.php");
use Dotenv\Dotenv;

session_start();

$isLocal = strcasecmp($_SERVER['SERVER_NAME'] ?? '', 'localhost') === 0;
$envDirectory = $isLocal ? __DIR__ : dirname(__DIR__, 2) . '/private';
$envFile = $isLocal ? '.env' : '.env.production';
$dotenv = Dotenv::createImmutable($envDirectory, $envFile);
$dotenv->load();

$pdo = require __DIR__ . '/config/database.php';

$formValues = [
    'name' => '',
    'company' => '',
    'email' => '',
    'phone' => '',
    'message' => '',
    'consent' => false,
];
$errors = [];
$formError = '';
$successMessage = '';

if (isset($_SESSION['contact_form_flash'])) {
    $formFlash = $_SESSION['contact_form_flash'];
    unset($_SESSION['contact_form_flash']);

    $formValues = $formFlash['formValues'];
    $errors = $formFlash['errors'];
    $formError = $formFlash['formError'];
    $successMessage = $formFlash['successMessage'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $readPostValue = static function (string $key): string {
        $value = $_POST[$key] ?? '';
        return is_string($value) ? trim($value) : '';
    };

    foreach (['name', 'company', 'email', 'phone', 'message'] as $field) {
        $formValues[$field] = $readPostValue($field);
    }
    $formValues['consent'] = ($_POST['consent'] ?? '') === 'on';

    if ($formValues['name'] === '') {
        $errors['name'] = 'Please enter your name.';
    } elseif (mb_strlen($formValues['name'], 'UTF-8') > 100) {
        $errors['name'] = 'Your name must be 100 characters or fewer.';
    }

    if (mb_strlen($formValues['company'], 'UTF-8') > 150) {
        $errors['company'] = 'Company name must be 150 characters or fewer.';
    }

    if ($formValues['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (
        mb_strlen($formValues['email'], 'UTF-8') > 254
        || filter_var($formValues['email'], FILTER_VALIDATE_EMAIL) === false
    ) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    $phoneDigits = preg_replace('/\D+/', '', $formValues['phone']);
    if ($formValues['phone'] === '') {
        $errors['phone'] = 'Please enter your telephone number.';
    } elseif (
        mb_strlen($formValues['phone'], 'UTF-8') > 32
        || preg_match('/^[0-9+().\-\s]+$/', $formValues['phone']) !== 1
        || strlen($phoneDigits) < 7
        || strlen($phoneDigits) > 15
    ) {
        $errors['phone'] = 'Please enter a valid telephone number.';
    }

    if ($formValues['message'] === '') {
        $errors['message'] = 'Please enter a message.';
    } elseif (mb_strlen($formValues['message'], 'UTF-8') > 5000) {
        $errors['message'] = 'Your message must be 5000 characters or fewer.';
    }

    if ($errors === []) {
        try {
            $statement = $pdo->prepare(
                'INSERT INTO enquiries
                    (name, company, email, phone, message, marketing_consent)
                 VALUES
                    (:name, :company, :email, :phone, :message, :marketing_consent)'
            );
            $statement->bindValue(':name', $formValues['name'], PDO::PARAM_STR);
            $statement->bindValue(':company', $formValues['company'], PDO::PARAM_STR);
            $statement->bindValue(':email', $formValues['email'], PDO::PARAM_STR);
            $statement->bindValue(':phone', $formValues['phone'], PDO::PARAM_STR);
            $statement->bindValue(':message', $formValues['message'], PDO::PARAM_STR);
            $statement->bindValue(':marketing_consent', $formValues['consent'] ? 1 : 0, PDO::PARAM_INT);
            $statement->execute();

            $successMessage = 'Thank you. Your enquiry has been sent.';
            $formValues = [
                'name' => '',
                'company' => '',
                'email' => '',
                'phone' => '',
                'message' => '',
                'consent' => false,
            ];
        } catch (PDOException $exception) {
            error_log('Contact enquiry insert failed: ' . $exception->getMessage());
            $formError = 'We could not send your enquiry right now. Please try again later.';
        }
    }

    $_SESSION['contact_form_flash'] = [
        'formValues' => $formValues,
        'errors' => $errors,
        'formError' => $formError,
        'successMessage' => $successMessage,
    ];
    header('Location: contact-us.php', true, 303);
    exit;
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