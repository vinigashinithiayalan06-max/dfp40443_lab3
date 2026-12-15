<?php
namespace Dfp40443;

/** Display text safely (prevent XSS) */
function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES, 'UTF-8');
}

/** Reusable alert component */
function alert(string $message, string $type = 'danger'): string
{
    return '<div class="alert alert-' . e($type) . '">' . e($message) . '</div>';
}

/** Load the list of users */
function load_users(string $file): array
{
    if (!is_file($file)) {
        throw new \RuntimeException("User file not found: $file");
    }

    return require $file;
}
