<?php

declare(strict_types=1);

namespace App\Core;

/** Shows a template from views/ inside the main layout. */
final class View
{
    /** Shows a template inside the layout (header, flash messages, footer). */
    public static function render(string $template, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        $content = self::capture($template, $data);
        echo self::capture('layout', [
            'content' => $content,
            'title' => $data['title'] ?? 'Camagru',
            'currentUser' => Auth::user(),
            'flashes' => Session::takeFlashes(),
        ]);
    }

    /** Shows the "page not found" error page. */
    public static function notFound(): void
    {
        self::render('errors/error', ['code' => 404, 'message' => 'This page does not exist.'], 404);
    }

    /** Runs a template with its data and returns the HTML as a string. */
    private static function capture(string $template, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require ROOT . '/views/' . $template . '.php';
        return (string) ob_get_clean();
    }
}
