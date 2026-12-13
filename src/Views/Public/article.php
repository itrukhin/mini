<?php
/** @var array $article */
/** @var string $content */
/** @var array|null $parent */
/** @var array $children */

$pageTitle = htmlspecialchars($article['title']) . ' — Mini';
ob_start();
?>

<article class="article-full">
    <header class="article-full__header">
        <h1><?= htmlspecialchars($article['title']) ?></h1>
        <div class="article-full__meta">
            <span>
                <?= date('d F Y', strtotime($article['createdAt'] ?? '')) ?>
            </span>
            <?php if ($parent): ?>
                <span>
                    <a href="/article?slug=<?= htmlspecialchars($parent['slug']) ?>" class="breadcrumb">
                        ← <?= htmlspecialchars($parent['title']) ?>
                    </a>
                </span>
            <?php endif; ?>
        </div>
    </header>

    <div class="article-full__content">
        <?= $content ?>
    </div>

    <?php if (!empty($children)): ?>
        <aside class="article-full__children">
            <h2>Содержание</h2>
            <ul>
                <?php foreach ($children as $child): ?>
                    <li>
                        <a href="/article?slug=<?= htmlspecialchars($child['slug']) ?>">
                            <?= htmlspecialchars($child['title']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </aside>
    <?php endif; ?>
</article>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
