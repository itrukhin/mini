<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Админка') ?> — Mini</title>
    <link rel="stylesheet" href="/public/assets/css/app.css">
</head>
<body class="admin-body">
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <a href="/admin" class="nav-logo">Mini Admin</a>
            <nav class="admin-nav">
                <a href="/admin">Дашборд</a>
                <a href="/admin/articles">Статьи</a>
                <a href="/admin/users">Пользователи</a>
                <a href="/tree" target="_blank">Публичный сайт</a>
                <a href="/admin/logout" class="admin-nav__logout">Выйти</a>
            </nav>
        </aside>

        <main class="admin-content">
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert--success"><?= $_SESSION['success'] ?></div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert--error"><?= $_SESSION['error'] ?></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <?= $content ?? '' ?>
        </main>
    </div>
</body>
</html>
