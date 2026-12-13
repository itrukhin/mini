<?php
/** @var array $tree */

$pageTitle = 'Дерево статей — Mini';
ob_start();
?>

<section class="hero">
    <h1>Дерево статей</h1>
    <p class="subtitle">Навигация по разделам и подразделам</p>
</section>

<?php if (empty($tree)): ?>
    <div class="empty-state">
        <p>Статей пока нет.</p>
    </div>
<?php else: ?>
    <div class="tree">
        <?php foreach ($tree as $article): ?>
            <div class="tree__item">
                <div class="tree__header">
                    <a href="/article?slug=<?= htmlspecialchars($article['slug']) ?>" class="tree__title">
                        <?= htmlspecialchars($article['title']) ?>
                    </a>
                    <span class="tree__date"><?= date('d.m.Y', strtotime($article['createdAt'] ?? '')) ?></span>
                </div>
                <?php if (!empty($article['children'])): ?>
                    <div class="tree__children">
                        <?php foreach ($article['children'] as $child): ?>
                            <div class="tree__item">
                                <div class="tree__header">
                                    <a href="/article?slug=<?= htmlspecialchars($child['slug']) ?>" class="tree__title">
                                        <?= htmlspecialchars($child['title']) ?>
                                    </a>
                                    <span class="tree__date"><?= date('d.m.Y', strtotime($child['createdAt'] ?? '')) ?></span>
                                </div>
                                <?php if (!empty($child['children'])): ?>
                                    <div class="tree__children">
                                        <?php foreach ($child['children'] as $grandchild): ?>
                                            <div class="tree__item">
                                                <div class="tree__header">
                                                    <a href="/article?slug=<?= htmlspecialchars($grandchild['slug']) ?>" class="tree__title">
                                                        <?= htmlspecialchars($grandchild['title']) ?>
                                                    </a>
                                                    <span class="tree__date"><?= date('d.m.Y', strtotime($grandchild['createdAt'] ?? '')) ?></span>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
