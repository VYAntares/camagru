<?php

declare(strict_types=1);

// Small helper functions used everywhere.

use App\Core\Csrf;

/** Read a setting from the environment (.env, passed by Docker). */
function env(string $key, string $default = ''): string
{
    $value = getenv($key);
    return ($value === false || $value === '') ? $default : $value;
}

/** Escape text before we put it in HTML. Use it for ALL user data. */
function e(?string $text): string
{
    return htmlspecialchars($text ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Full URL for links in emails. */
function absolute_url(string $path): string
{
    return rtrim(env('APP_URL', 'http://localhost:8000'), '/') . $path;
}

/** Send the user to another page and stop. */
function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

/** Hidden input with the CSRF token. Put it in every POST form. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(Csrf::token()) . '">';
}

/** Read a text field from the POST data. Never returns an array. */
function post(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

/** Same as post(), but without trim. For passwords. */
function post_raw(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

/** Read a text field from the query string. */
function query(string $key): string
{
    $value = $_GET[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

/** Format a date from the database for display. */
function format_date(string $date): string
{
    return date('d M Y, H:i', strtotime($date));
}

/** URL of a CSS or JS file, with its change time, so the browser loads the new version after an update. */
function asset(string $path): string
{
    $time = @filemtime(ROOT . '/public' . $path);
    return e($path . ($time ? '?v=' . $time : ''));
}
