<?php
/** @var array $articles */
/** @var array $flatArticles */
/** @var \App\Services\AuthService $authService */

$pageTitle = 'Статьи — Админка';
ob_start();

// Получить всех пользователей для выбора автора
$users = (new \App\Services\DataService())->read('users.json');
?>

<section class="hero">
    <h1>Статьи</h1>
    <button class="btn btn--primary" onclick="toggleForm()">+ Новая статья</button>
</section>

<!-- Форма создания/редактирования -->
<div id="articleForm" class="article-form" style="display:none">
    <form method="POST" action="/admin/articles">
        <input type="hidden" name="id" id="editId" value="">
        <input type="hidden" name="status" id="editStatus" value="draft">

        <div class="form-group">
            <label for="title">Заголовок</label>
            <input type="text" id="title" name="title" required placeholder="Введите заголовок...">
        </div>

        <div class="form-group">
            <label for="parentId">Родительская статья</label>
            <select id="parentId" name="parentId">
                <option value="">— Нет (корневая статья) —</option>
                <?php foreach ($flatArticles as $a): ?>
                    <?php if ((string)($a['id'] ?? '') !== (string)($_POST['id'] ?? '')): ?>
                        <option value="<?= $a['id'] ?>">
                            <?= str_repeat('  ', (int)($a['_depth'] ?? 0)) ?>
                            <?= htmlspecialchars($a['title']) ?>
                        </option>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="content">Содержимое (Markdown)</label>
            <textarea id="content" name="content" rows="15" placeholder="Пишите в Markdown..."></textarea>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" id="published" name="published" value="1">
                Опубликовать сразу
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Сохранить</button>
            <button type="button" class="btn btn--secondary" onclick="toggleForm()">Отмена</button>
        </div>
    </form>
</div>

<!-- Список статей -->
<div class="articles-tree">
    <?php foreach ($articles as $article): ?>
        <div class="tree-item">
            <div class="tree-item__header">
                <strong><?= htmlspecialchars($article['title']) ?></strong>
                <?php if (($article['status'] ?? 'draft') === 'draft'): ?>
                    <span class="badge badge--draft">Черновик</span>
                <?php else: ?>
                    <span class="badge badge--published">Опубликована</span>
                <?php endif; ?>
                <span class="tree-item__date"><?= date('d.m.Y', strtotime($article['createdAt'] ?? '')) ?></span>
                <div class="tree-item__actions">
                    <button class="btn btn--small" onclick="editArticle(<?= htmlspecialchars(json_encode($article)) ?>)">Изменить</button>
                    <form method="POST" action="/admin/articles/delete" style="display:inline" onsubmit="return confirm('Удалить статью?')">
                        <input type="hidden" name="id" value="<?= $article['id'] ?>">
                        <button type="submit" class="btn btn--small btn--danger">Удалить</button>
                    </form>
                </div>
            </div>
            <?php if (!empty($article['children'])): ?>
                <div class="tree-item__children">
                    <?php foreach ($article['children'] as $child): ?>
                        <div class="tree-item tree-item--nested">
                            <div class="tree-item__header">
                                <strong><?= htmlspecialchars($child['title']) ?></strong>
                                <?php if (($child['status'] ?? 'draft') === 'draft'): ?>
                                    <span class="badge badge--draft">Черновик</span>
                                <?php else: ?>
                                    <span class="badge badge--published">Опубликована</span>
                                <?php endif; ?>
                                <span class="tree-item__date"><?= date('d.m.Y', strtotime($child['createdAt'] ?? '')) ?></span>
                                <div class="tree-item__actions">
                                    <button class="btn btn--small" onclick="editArticle(<?= htmlspecialchars(json_encode($child)) ?>)">Изменить</button>
                                    <form method="POST" action="/admin/articles/delete" style="display:inline" onsubmit="return confirm('Удалить статью?')">
                                        <input type="hidden" name="id" value="<?= $child['id'] ?>">
                                        <button type="submit" class="btn btn--small btn--danger">Удалить</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<script>
function toggleForm() {
    const form = document.getElementById('articleForm');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
    if (form.style.display === 'block') {
        document.getElementById('title').focus();
        document.getElementById('editId').value = '';
        document.getElementById('title').value = '';
        document.getElementById('content').value = '';
        document.getElementById('parentId').value = '';
        document.getElementById('editStatus').value = 'draft';
        document.querySelector('#articleForm form').action = '/admin/articles';
    }
}

function editArticle(article) {
    const form = document.getElementById('articleForm');
    form.style.display = 'block';
    document.getElementById('editId').value = article.id;
    document.getElementById('title').value = article.title;
    document.getElementById('content').value = article.content || '';
    document.getElementById('parentId').value = article.parentId || '';
    document.getElementById('editStatus').value = article.status || 'draft';
    document.querySelector('#articleForm form').action = '/admin/articles/edit';

    const publishedCheckbox = document.getElementById('published');
    publishedCheckbox.checked = article.status === 'published';

    // Scroll to form
    form.scrollIntoView({ behavior: 'smooth' });
}
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
