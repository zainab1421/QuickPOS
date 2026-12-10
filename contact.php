<?php
/**
 * Handles the contact form POST.
 * Invalid input  -> back to the form with error messages (Post/Redirect/Get).
 * Valid input    -> simulated submission, redirect to thank-you page.
 * No database or real email is used.
 */

declare(strict_types=1);

require_once __DIR__ . '/src/validation.php';

session_start();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: index.php#contact');
    exit;
}

$result = validate_contact($_POST);

if (!$result['valid']) {
    $_SESSION['form_errors'] = $result['errors'];
    $_SESSION['form_old'] = $result['data'];
    header('Location: index.php#contact');
    exit;
}

// Simulated successful submission.
$_SESSION['contact_name'] = $result['data']['name'];
header('Location: thank-you.php');
exit;
