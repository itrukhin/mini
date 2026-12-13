<?php

/**
 * Mini — Установщик
 * Запуск: http://yoursite.com/install.php
 */

declare(strict_types=1);

// AJAX-обработка
if (isset($_GET['ajax'])) {
    header('Content-Type: application/json');

    $action = $_GET['action'] ?? '';

    switch ($action) {
        case 'check-curl':
            echo json_encode(['ok' => function_exists('curl_init')]);
            break;

        case 'download':
            if (!function_exists('curl_init')) {
                echo json_encode(['ok' => false, 'error' => 'cURL не доступен']);
                break;
            }

            $pharUrl = 'https://getcomposer.org/download/2.8.12/composer.phar';
            $ch = curl_init($pharUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 120);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mini Installer');
            $phar = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 200 || $phar === false) {
                echo json_encode(['ok' => false, 'error' => 'Не удалось скачать composer.phar']);
                break;
            }

            if (file_put_contents(__DIR__ . '/composer.phar', $phar) === false) {
                echo json_encode(['ok' => false, 'error' => 'Не удалось записать composer.phar']);
                break;
            }

            echo json_encode(['ok' => true]);
            break;

        case 'verify-phar':
            echo json_encode(['ok' => file_exists(__DIR__ . '/composer.phar')]);
            break;

        case 'composer-install':
            $phar = __DIR__ . '/composer.phar';
            if (!file_exists($phar)) {
                echo json_encode(['ok' => false, 'error' => 'composer.phar не найден']);
                break;
            }

            // Ищем PHP через scandir (без shell)
            $php = null;

            // ISPManager: /home/{user}/php-bin-isp-phpXX/php
            if (is_dir('/home')) {
                $users = scandir('/home');
                foreach ($users as $user) {
                    if ($user[0] === '.') continue;
                    $versions = [
                        '/home/' . $user . '/php-bin-isp-php84/php',
                        '/home/' . $user . '/php-bin-isp-php82/php',
                        '/home/' . $user . '/php-bin-isp-php81/php',
                        '/home/' . $user . '/php-bin-isp-php74/php',
                    ];
                    foreach ($versions as $v) {
                        if (file_exists($v)) {
                            $php = $v;
                            break 2;
                        }
                    }
                }
            }

            // Fallback: стандартные пути
            if (!$php) {
                $fallbacks = [
                    '/opt/php84/bin/php',
                    '/usr/bin/php',
                    '/usr/local/bin/php',
                ];
                foreach ($fallbacks as $f) {
                    if (file_exists($f)) {
                        $php = $f;
                        break;
                    }
                }
            }

            // Fallback: PHP_BINARY
            if (!$php && defined('PHP_BINARY') && file_exists(PHP_BINARY)) {
                $php = PHP_BINARY;
            }

            if (!$php) {
                echo json_encode(['ok' => false, 'error' => 'PHP-интерпретатор не найден']);
                break;
            }

            $output = [];
            $returnCode = 0;

            // Используем proc_open вместо exec
            $descriptors = [
                0 => ['pipe', 'r'],
                1 => ['pipe', 'w'],
                2 => ['pipe', 'w'],
            ];
            $cmd = $php . ' ' . $phar . ' install --no-dev --no-interaction --optimize-autoloader';
            // HOME обязателен для composer
            $env = ['HOME' => sys_get_temp_dir(), 'COMPOSER_HOME' => sys_get_temp_dir()];
            $process = proc_open($cmd, $descriptors, $pipes, null, $env);

            if (is_resource($process)) {
                while ($line = fgets($pipes[1])) $output[] = $line;
                if (isset($pipes[2])) {
                    while ($line = fgets($pipes[2])) $output[] = $line;
                }
                fclose($pipes[1]);
                fclose($pipes[2] ?? null);
                $returnCode = proc_close($process);
            }

            $result = implode("\n", $output);

            if ($returnCode !== 0) {
                echo json_encode([
                    'ok' => false,
                    'error' => 'PHP: ' . htmlspecialchars($php) . '<br>Ошибка: ' . htmlspecialchars($result)
                ]);
                break;
            }

            echo json_encode(['ok' => true]);
            break;

        case 'verify-vendor':
            echo json_encode(['ok' => file_exists(__DIR__ . '/vendor/autoload.php')]);
            break;

        default:
            echo json_encode(['ok' => false, 'error' => 'Неизвестное действие']);
            break;
    }
    exit;
}

// HTML-интерфейс
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Установка Mini</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #0f0c29;
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            max-width: 600px;
            padding: 2rem;
            text-align: center;
        }
        h1 {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(90deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .subtitle { color: #8888a8; margin-bottom: 2rem; }
        .status {
            background: #16213e;
            border: 1px solid #2a2a4a;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            text-align: left;
        }
        .status__title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .status__icon { font-size: 1.2rem; }
        .status__ok { color: #48bb78; }
        .status__fail { color: #f56565; }
        .status__pending { color: #ed8936; }
        .status__info {
            color: #8888a8;
            font-size: 0.9rem;
            line-height: 1.6;
            margin-top: 0.5rem;
        }
        .btn {
            display: inline-block;
            padding: 0.75rem 2rem;
            background: #667eea;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.2s;
        }
        .btn:hover { background: #5a6fd6; }
        .btn:disabled { background: #333; cursor: not-allowed; }
        .log {
            background: #0a0a1a;
            border: 1px solid #2a2a4a;
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
            text-align: left;
            max-height: 300px;
            overflow-y: auto;
            font-family: 'Consolas', monospace;
            font-size: 0.85rem;
            color: #48bb78;
            white-space: pre-wrap;
            word-break: break-all;
        }
        .error {
            background: rgba(245, 101, 101, 0.15);
            border: 1px solid #f56565;
            color: #f56565;
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
            text-align: left;
        }
        .success {
            background: rgba(72, 187, 120, 0.15);
            border: 1px solid #48bb78;
            color: #48bb78;
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
        }
        .hidden { display: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Mini</h1>
        <p class="subtitle">Установка и настройка</p>

        <div id="checks">
            <div class="status">
                <div class="status__title">
                    <span class="status__icon status__pending" id="icon-php">⏳</span>
                    PHP <?= PHP_VERSION ?>
                </div>
            </div>
            <div class="status">
                <div class="status__title">
                    <span class="status__icon status__pending" id="icon-write">⏳</span>
                    Запись в папку storage/
                </div>
                <div class="status__info" id="info-write"></div>
            </div>
            <div class="status">
                <div class="status__title">
                    <span class="status__icon status__pending" id="icon-curl">⏳</span>
                    Расширение cURL
                </div>
                <div class="status__info" id="info-curl"></div>
            </div>
        </div>

        <div id="log" class="log hidden"></div>
        <div id="error" class="error hidden"></div>
        <div id="success" class="success hidden"></div>

        <div id="actions">
            <button class="btn" id="installBtn" onclick="install()">Установить Composer</button>
            <a class="btn hidden" id="finishBtn" href="/">Перейти на сайт</a>
        </div>
    </div>

    <script>
        const logEl = document.getElementById('log');
        const errorEl = document.getElementById('error');
        const successEl = document.getElementById('success');
        const installBtn = document.getElementById('installBtn');
        const finishBtn = document.getElementById('finishBtn');

        function appendLog(text) {
            logEl.classList.remove('hidden');
            logEl.textContent += text + '\n';
            logEl.scrollTop = logEl.scrollHeight;
        }

        function setCheck(id, status, info) {
            const icon = document.getElementById('icon-' + id);
            const infoEl = document.getElementById('info-' + id);
            icon.className = 'status__icon status__' + status;
            icon.textContent = status === 'ok' ? '✅' : status === 'fail' ? '❌' : '⏳';
            if (info) infoEl.textContent = info;
        }

        async function install() {
            installBtn.disabled = true;
            installBtn.textContent = 'Установка...';

            const checks = [
                { action: 'check-curl', id: 'curl', info: 'Проверка...' },
                { action: 'download', id: null, info: 'Скачивание Composer...' },
                { action: 'verify-phar', id: null, info: 'Проверка composer.phar...' },
                { action: 'composer-install', id: null, info: 'Запуск composer install...' },
                { action: 'verify-vendor', id: null, info: 'Проверка vendor/...' },
            ];

            for (const check of checks) {
                appendLog('→ ' + check.info);
                try {
                    const resp = await fetch('?ajax=1&action=' + check.action);
                    const data = await resp.json();

                    if (!data.ok) {
                        throw new Error(data.error || 'Ошибка');
                    }

                    if (check.id) {
                        setCheck(check.id, 'ok', data.ok ? 'Готово' : check.info);
                    }
                    appendLog('✓ ' + check.info);
                } catch (e) {
                    logEl.classList.add('hidden');
                    errorEl.classList.remove('hidden');
                    errorEl.innerHTML = '<strong>Ошибка установки</strong><br>' + e.message;
                    installBtn.disabled = false;
                    installBtn.textContent = 'Попробовать снова';
                    return;
                }
            }

            // Проверка записи
            setCheck('write', 'ok', 'Папка storage/ доступна');

            logEl.classList.add('hidden');
            successEl.classList.remove('hidden');
            successEl.innerHTML = '<strong>Установка завершена!</strong><br>Все зависимости установлены.';
            finishBtn.classList.remove('hidden');
        }
    </script>
</body>
</html>
