<?php
/**
 * QuickPOS contact-form validation.
 *
 * Kept separate from the page so it can be unit-tested without a browser
 * (see tests/ContactValidationTest.php).
 */

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

const NAME_MAX_LENGTH = 100;
const MESSAGE_MIN_LENGTH = 10;
const MESSAGE_MAX_LENGTH = 2000;

/**
 * Validate contact-form input.
 *
 * @param array $input Raw input, normally $_POST.
 * @return array{valid: bool, errors: array<string, string>, data: array<string, string>}
 */
function validate_contact(array $input): array
{
    $data = [
        'name'    => trim((string) ($input['name'] ?? '')),
        'email'   => trim((string) ($input['email'] ?? '')),
        'message' => trim((string) ($input['message'] ?? '')),
    ];

    $errors = [];

    // Name
    if ($data['name'] === '') {
        $errors['name'] = 'Please enter your name.';
    } elseif (mb_strlen($data['name']) > NAME_MAX_LENGTH) {
        $errors['name'] = 'Name must be ' . NAME_MAX_LENGTH . ' characters or fewer.';
    } elseif (preg_match('/[\r\n\t\x00-\x1F\x7F]/', $data['name']) === 1) {
        // Block line breaks/control characters (prevents header-injection style input).
        $errors['name'] = 'Name must be on a single line.';
    }

    // Email
    if ($data['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address, e.g. name@example.com.';
    }

    // Message
    if ($data['message'] === '') {
        $errors['message'] = 'Please enter a message.';
    } elseif (mb_strlen($data['message']) < MESSAGE_MIN_LENGTH) {
        $errors['message'] = 'Message must be at least ' . MESSAGE_MIN_LENGTH . ' characters.';
    } elseif (mb_strlen($data['message']) > MESSAGE_MAX_LENGTH) {
        $errors['message'] = 'Message must be ' . MESSAGE_MAX_LENGTH . ' characters or fewer.';
    }

    return [
        'valid'  => $errors === [],
        'errors' => $errors,
        'data'   => $data,
    ];
}
