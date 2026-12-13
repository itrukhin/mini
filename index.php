<?php

/**
 * Mini — Front Controller
 * Единая точка входа. Маршрутизация и рендеринг.
 */

declare(strict_types=1);

// Autoload
require_once __DIR__ . '/vendor/autoload.php';

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Router
$config = require __DIR__ . '/config/routes.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$uri = '/' . trim($uri, '/');
$method = $_SERVER['REQUEST_METHOD'];

// Static assets — serve directly from public/
if (str_starts_with($uri, '/public/')) {
    $assetPath = __DIR__ . '/' . $uri;
    if (file_exists($assetPath) && is_file($assetPath)) {
        $ext = pathinfo($assetPath, PATHINFO_EXTENSION);
        $mimeTypes = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            'ico' => 'image/x-icon',
        ];
        $mime = $mimeTypes[$ext] ?? 'application/octet-stream';
        header("Content-Type: $mime");
        readfile($assetPath);
        exit;
    }
}

// Route matching
$route = null;
foreach ($config as $r) {
    if ($r['path'] === $uri && ($r['method'] === '*' || $r['method'] === $method)) {
        $route = $r;
        break;
    }
}

if (!$route) {
    http_response_code(404);
    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>404 — Страница не найдена</title>';
    echo '<style>body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;background:#0f0c29;color:#fff;text-align:center;}h1{font-size:4rem;margin:0}p{color:#888;font-size:1.2rem}</style>';
    echo '</head><body><div><h1>404</h1><p>Страница не найдена</p></div></body></html>';
    exit;
}

// Dispatch
$controllerClass = $route['controller'];
$action = $route['action'];

$controller = new $controllerClass();
$controller->$action();
