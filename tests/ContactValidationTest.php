<?php
/**
 * Automated tests for the QuickPOS contact-form validation.
 *
 * Plain PHP, no framework needed. Run from the project root:
 *     php tests/ContactValidationTest.php
 *
 * Exits with code 1 if any assertion fails, so CI fails too.
 */

declare(strict_types=1);

require_once __DIR__ . '/../src/validation.php';

$passed = 0;
$failed = 0;

function check(string $testName, bool $condition, string $detail = ''): void
{
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "  PASS  {$testName}\n";
    } else {
        $failed++;
        echo "  FAIL  {$testName}" . ($detail !== '' ? " -> {$detail}" : '') . "\n";
    }
}

$valid = [
    'name'    => 'Ali Khan',
    'email'   => 'ali.khan@example.com',
    'message' => 'I would like a demo of the Pro plan.',
];

echo "QuickPOS contact-form validation tests\n";
echo str_repeat('-', 40) . "\n";

// 1. Empty name is rejected
$r = validate_contact(array_merge($valid, ['name' => '']));
check('empty name is rejected', $r['valid'] === false && isset($r['errors']['name']), json_encode($r['errors']));

// 2. Whitespace-only name is rejected
$r = validate_contact(array_merge($valid, ['name' => '    ']));
check('whitespace-only name is rejected', $r['valid'] === false && isset($r['errors']['name']), json_encode($r['errors']));

// 3. Invalid email is rejected
$r = validate_contact(array_merge($valid, ['email' => 'not-an-email']));
check('invalid email is rejected', $r['valid'] === false && isset($r['errors']['email']), json_encode($r['errors']));

// 4. Empty email is rejected
$r = validate_contact(array_merge($valid, ['email' => '']));
check('empty email is rejected', $r['valid'] === false && isset($r['errors']['email']), json_encode($r['errors']));

// 5. Empty message is rejected
$r = validate_contact(array_merge($valid, ['message' => '']));
check('empty message is rejected', $r['valid'] === false && isset($r['errors']['message']), json_encode($r['errors']));

// 6. Too-short message is rejected
$r = validate_contact(array_merge($valid, ['message' => 'Hi']));
check('too-short message is rejected', $r['valid'] === false && isset($r['errors']['message']), json_encode($r['errors']));

// 7. Valid input is accepted
$r = validate_contact($valid);
check('valid input is accepted', $r['valid'] === true && $r['errors'] === [], json_encode($r['errors']));

// 8. Valid input is trimmed
$r = validate_contact(['name' => '  Ali Khan  ', 'email' => ' ali.khan@example.com ', 'message' => '  I would like a demo.  ']);
check('input is trimmed', $r['valid'] === true && $r['data']['name'] === 'Ali Khan' && $r['data']['email'] === 'ali.khan@example.com', json_encode($r['data']));

// 9. Missing fields entirely produce all three errors
$r = validate_contact([]);
check('missing fields give three errors', $r['valid'] === false && count($r['errors']) === 3, json_encode($r['errors']));

// 10. Name containing line breaks is rejected
$r = validate_contact(array_merge($valid, ['name' => "Ali\r\nBcc: spam@example.com"]));
check('name with line breaks is rejected', $r['valid'] === false && isset($r['errors']['name']), json_encode($r['errors']));

echo str_repeat('-', 40) . "\n";
echo "Passed: {$passed}  Failed: {$failed}\n";

exit($failed > 0 ? 1 : 0);
