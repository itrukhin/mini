<?php
/** @var array $articles */
/** @var string $query */

$pageTitle = 'Поиск — Mini';
ob_start();
?>

<section class="hero">
    <h1>Поиск</h1>
    <form action="/search" method="GET" class="search-form">
        <input type="text" name="q" value="<?= htmlspecialchars($query) ?>" placeholder="Поиск по статьям..." class="search-input">
        <button type="submit" class="btn btn--primary">Найти</button>
    </form>
</section>

<?php if ($query): ?>
    <p class="search-result">Найдено: <?= count($articles) ?> <?= count($articles) === 1 ? 'результат' : (count($articles) < 5 ? 'результата' : 'результатов') ?></p>

    <?php if (empty($articles)): ?>
        <div class="empty-state">
            <p>По запросу «<?= htmlspecialchars($query) ?>» ничего не найдено.</p>
        </div>
    <?php else: ?>
        <div class="articles-grid">
            <?php foreach ($articles as $article): ?>
                <article class="article-card">
                    <h2 class="article-card__title">
                        <a href="/article?slug=<?= htmlspecialchars($article['slug']) ?>">
                            <?= htmlspecialchars($article['title']) ?>
                        </a>
                    </h2>
                    <div class="article-card__meta">
                        <span><?= date('d.m.Y', strtotime($article['createdAt'] ?? '')) ?></span>
                    </div>
                    <p class="article-card__preview">
                        <?= htmlspecialchars(mb_substr(strip_tags($article['content'] ?? ''), 0, 200)) ?>...
                    </p>
                    <a href="/article?slug=<?= htmlspecialchars($article['slug']) ?>" class="article-card__link">Читать →</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
