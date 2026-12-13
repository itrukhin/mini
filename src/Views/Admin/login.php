<?php
/** @var string|null $error */

$pageTitle = 'Вход — Админка';
ob_start();
?>

<div class="login-page">
    <div class="login-card">
        <h1>Вход в админку</h1>

        <?php if ($error): ?>
            <div class="alert alert--error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST" action="/admin/login" class="login-form">
            <div class="form-group">
                <label for="username">Имя пользователя</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn--primary btn--full">Войти</button>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="/public/assets/css/app.css">
</head>
<body class="login-body">
    <main class="login-main">
        <?= $content ?>
    </main>
</body>
</html>
