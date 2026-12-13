<?php

/**
 * Mini - PHP Web Application
 * Page not ready yet.
 */

declare(strict_types=1);

// Application bootstrap
$projectRoot = dirname(__DIR__);
require_once $projectRoot . '/vendor/autoload.php';

// Render stub page
http_response_code(503);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini — Скоро открытие</title>
    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
        }

        .container {
            text-align: center;
            padding: 2rem;
            max-width: 600px;
        }

        .logo {
            font-size: 4rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            margin-bottom: 1rem;
            background: linear-gradient(90deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .subtitle {
            font-size: 1.5rem;
            font-weight: 300;
            margin-bottom: 1.5rem;
            color: #b8b8d0;
        }

        .message {
            font-size: 1rem;
            line-height: 1.8;
            color: #8888a8;
            margin-bottom: 2rem;
        }

        .loader {
            width: 60px;
            height: 60px;
            margin: 0 auto 2rem;
            border: 3px solid rgba(102, 126, 234, 0.2);
            border-top-color: #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .version {
            font-size: 0.85rem;
            color: #555570;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">MINI</div>
        <div class="subtitle">Скоро открытие</div>
        <div class="loader"></div>
        <p class="message">
            Мы работаем над чем-то особенным.<br>
            Этот проект скоро будет запущен.
        </p>
        <p class="version">PHP <?= htmlspecialchars(PHP_VERSION) ?></p>
    </div>
</body>
</html>
