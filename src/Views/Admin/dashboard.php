<?php
/** @var int $totalArticles */
/** @var int $published */
/** @var int $drafts */
/** @var int $totalUsers */

$pageTitle = 'Дашборд — Админка';
ob_start();
?>

<section class="hero">
    <h1>Дашборд</h1>
</section>

<div class="dashboard-stats">
    <div class="stat-card">
        <div class="stat-card__value"><?= $totalArticles ?></div>
        <div class="stat-card__label">Всего статей</div>
    </div>
    <div class="stat-card stat-card--green">
        <div class="stat-card__value"><?= $published ?></div>
        <div class="stat-card__label">Опубликовано</div>
    </div>
    <div class="stat-card stat-card--orange">
        <div class="stat-card__value"><?= $drafts ?></div>
        <div class="stat-card__label">Черновиков</div>
    </div>
    <div class="stat-card stat-card--blue">
        <div class="stat-card__value"><?= $totalUsers ?></div>
        <div class="stat-card__label">Пользователей</div>
    </div>
</div>

<div class="dashboard-actions">
    <a href="/admin/articles" class="btn btn--primary">Управление статьями</a>
    <a href="/admin/users" class="btn btn--secondary">Пользователи</a>
    <a href="/" target="_blank" class="btn btn--outline">Открыть сайт</a>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
