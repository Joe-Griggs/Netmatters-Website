<?php
$pageTitle = $pageTitle ?? 'Netmatters Homepage';
$pageLanguage = $pageLanguage ?? 'en';
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($pageLanguage, ENT_QUOTES, 'UTF-8'); ?>">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="css/splide.min.css">
        <link rel="stylesheet" href="css/styles.css">
        <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    </head>
    <body>
