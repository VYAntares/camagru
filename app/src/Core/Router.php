<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Finds the controller method for a URL.
 * "{id}" in a path matches a number and is given to the method.
 */
final class Router
{
    /** @var array<int, array{method: string, regex: string, handler: array{0: class-string, 1: string}}> */
    private array $routes = [];

    /** Adds a page for a GET request. */
    public function get(string $path, array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    /** Adds an action for a POST request. */
    public function post(string $path, array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    /** Saves a route. The path becomes a regex: "{id}" matches a number. */
    private function add(string $method, string $path, array $handler): void
    {
        $regex = '#^' . str_replace('\{id\}', '(\d+)', preg_quote($path, '#')) . '$#';
        $this->routes[] = ['method' => $method, 'regex' => $regex, 'handler' => $handler];
    }

    /** Finds the route for the URL, checks the CSRF token for POST and calls the controller. */
    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            $path = '/';
        }
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        $pathFound = false;
        foreach ($this->routes as $route) {
            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }
            $pathFound = true;
            if ($route['method'] !== $method) {
                continue;
            }

            // Every POST must come from one of our own forms.
            if ($method === 'POST' && !Csrf::check(post('csrf_token'))) {
                View::render('errors/error', [
                    'code' => 403,
                    'message' => 'Your form has expired. Please go back, reload the page and try again.',
                ], 403);
                return;
            }

            [$class, $action] = $route['handler'];
            $params = array_map('intval', array_slice($matches, 1));
            (new $class())->$action(...$params);
            return;
        }

        if ($pathFound) {
            View::render('errors/error', ['code' => 405, 'message' => 'This action is not allowed.'], 405);
            return;
        }
        View::notFound();
    }
}
