<?php

class Router
{
    public static array $routes = [];

    public function __construct($uri = '')
    {
    }

    public static function get(string $uri, array $handler): void
    {
        $regex = self::convertToRegex($uri);
        self::$routes[$regex] = ['handler' => $handler];
    }

    public static function post(string $uri, array $handler): void
    {
        $regex = self::convertToRegex($uri);
        self::$routes[$regex] = ['handler' => $handler];
    }

    // private static function convertToRegex(string $uri): string
    // {
    //     $regex = preg_replace('#\{[\w]+\}#', '([\w\-]+)', $uri);
    //     if ($uri === '/') {
    //         return '#^/$#';
    //     }
    //     return '#^' . rtrim($regex, '/') . '$#';
    // }

    private static function convertToRegex(string $uri): string
    {
        // แปลง {param} หรือ {param:regex} เป็น regex
        $regex = preg_replace_callback(
            '#\{([\w]+)(?::([^}]+))?\}#',
            function ($matches) {
                $param = $matches[1];
                $pattern = $matches[2] ?? '[\w\-]+'; // default pattern
                return '(' . $pattern . ')';
            },
            $uri
        );

        if ($uri === '/') {
            return '#^/$#';
        }

        return '#^' . rtrim($regex, '/') . '$#';
    }
}
