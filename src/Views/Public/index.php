<?php
/** @var array $articles */
/** @var int $page */
/** @var int $totalPages */
/** @var string|null $parentId */

$pageTitle = 'Статьи — Mini';
ob_start();
?>

<section class="hero">
    <h1>Статьи</h1>
    <?php if ($parentId): ?>
        <p class="subtitle">Раздел: <a href="/tree" style="color:#667eea">дерево</a></p>
    <?php endif; ?>
</section>

<?php if (empty($articles)): ?>
    <div class="empty-state">
        <p>Статей пока нет.</p>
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
                    <?php if (($article['status'] ?? '') === 'draft'): ?>
                        <span class="badge badge--draft">Черновик</span>
                    <?php endif; ?>
                </div>
                <p class="article-card__preview">
                    <?= htmlspecialchars(mb_substr(strip_tags($article['content'] ?? ''), 0, 200)) ?>...
                </p>
                <a href="/article?slug=<?= htmlspecialchars($article['slug']) ?>" class="article-card__link">Читать →</a>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
        <nav class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?><?= $parentId ? '&parent=' . $parentId : '' ?>"
                   class="pagination__item <?= $i === $page ? 'pagination__item--active' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
