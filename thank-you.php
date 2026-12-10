<?php
declare(strict_types=1);

require_once __DIR__ . '/src/validation.php';

session_start();

if (!isset($_SESSION['contact_name'])) {
    header('Location: index.php#contact');
    exit;
}

$name = $_SESSION['contact_name'];
unset($_SESSION['contact_name']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You | QuickPOS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="thanks-page">
    <main class="thanks-card">
        <div class="thanks-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
        </div>
        <h1>Thanks, <?= e($name) ?>!</h1>
        <p>Your message has been received. A QuickPOS specialist will get back to you within one business day.</p>
        <a href="index.php" class="btn btn-primary">Back to QuickPOS</a>
    </main>
</body>
</html>
