<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Mini') ?></title>
    <link rel="stylesheet" href="/public/assets/css/app.css">
</head>
<body>
    <header class="header">
        <nav class="nav">
            <a href="/" class="nav-logo">Mini</a>
            <div class="nav-links">
                <a href="/">Статьи</a>
                <a href="/tree">Дерево</a>
                <a href="/search">Поиск</a>
                <a href="/admin">Админка</a>
            </div>
        </nav>
    </header>

    <main class="main">
        <?= $content ?? '' ?>
    </main>

    <footer class="footer">
        <p>&copy; <?= date('Y') ?> Mini. Все права защищены.</p>
    </footer>
</body>
</html>
