<?php
/**
 * Shared helpers for QuickPOS.
 */

declare(strict_types=1);

/**
 * Escape a value for safe HTML output.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Include a page section from partials/ if it exists.
 * Sections are added one at a time (one per Jira Epic), so a missing
 * section is skipped rather than breaking the page.
 *
 * @param array<string, mixed> $vars Variables the section needs.
 */
function render_section(string $name, array $vars = []): void
{
    $file = __DIR__ . '/../partials/' . $name . '.php';
    if (!is_file($file)) {
        return;
    }
    extract($vars, EXTR_SKIP);
    include $file;
}
