<?php
declare(strict_types=1);

require_once __DIR__ . '/src/helpers.php';

session_start();

// Errors and previous input from a failed contact submission (one-time).
$formErrors = $_SESSION['form_errors'] ?? [];
$formOld = $_SESSION['form_old'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_old']);

$year = date('Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="QuickPOS – the fast, simple point of sale for modern retail and restaurants.">
    <title>QuickPOS | Point of Sale for Modern Businesses</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php render_section('header'); ?>

    <main id="main">
        <?php
        foreach (['hero', 'features', 'pricing', 'contact'] as $section) {
            render_section($section, ['formErrors' => $formErrors, 'formOld' => $formOld]);
        }
        ?>
    </main>

    <?php render_section('footer', ['year' => $year]); ?>

    <script src="assets/js/main.js"></script>
</body>
</html>
