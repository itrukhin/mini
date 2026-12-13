<?php
/** @var array $users */

$pageTitle = 'Пользователи — Админка';
ob_start();
?>

<section class="hero">
    <h1>Пользователи</h1>
    <button class="btn btn--primary" onclick="toggleForm()">+ Добавить пользователя</button>
</section>

<!-- Форма создания/редактирования -->
<div id="userForm" class="article-form" style="display:none">
    <form method="POST" action="/admin/users">
        <input type="hidden" name="id" id="editUserId" value="">

        <div class="form-group">
            <label for="username">Имя пользователя</label>
            <input type="text" id="username" name="username" required placeholder="Логин...">
        </div>

        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" placeholder="Оставьте пустым для сохранения текущего">
        </div>

        <div class="form-group">
            <label for="role">Роль</label>
            <select id="role" name="role">
                <option value="manager">Менеджер</option>
                <option value="admin">Администратор</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">Сохранить</button>
            <button type="button" class="btn btn--secondary" onclick="toggleForm()">Отмена</button>
        </div>
    </form>
</div>

<!-- Таблица пользователей -->
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Имя пользователя</th>
            <th>Роль</th>
            <th>Дата создания</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td>
                    <?php if ($user['role'] === 'admin'): ?>
                        <span class="badge badge--admin">Админ</span>
                    <?php else: ?>
                        <span class="badge badge--manager">Менеджер</span>
                    <?php endif; ?>
                </td>
                <td><?= date('d.m.Y', strtotime($user['createdAt'] ?? '')) ?></td>
                <td>
                    <button class="btn btn--small" onclick="editUser(<?= htmlspecialchars(json_encode($user)) ?>)">Изменить</button>
                    <?php if ((int)($user['id'] ?? 0) !== (int)($_SESSION['user_id'] ?? 0)): ?>
                        <form method="POST" action="/admin/users/delete" style="display:inline" onsubmit="return confirm('Удалить пользователя?')">
                            <input type="hidden" name="id" value="<?= $user['id'] ?>">
                            <button type="submit" class="btn btn--small btn--danger">Удалить</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script>
function toggleForm() {
    const form = document.getElementById('userForm');
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
    if (form.style.display === 'block') {
        document.getElementById('username').focus();
        document.getElementById('editUserId').value = '';
        document.getElementById('username').value = '';
        document.getElementById('password').value = '';
        document.getElementById('role').value = 'manager';
        document.querySelector('#userForm form').action = '/admin/users';
    }
}

function editUser(user) {
    const form = document.getElementById('userForm');
    form.style.display = 'block';
    document.getElementById('editUserId').value = user.id;
    document.getElementById('username').value = user.username;
    document.getElementById('password').value = '';
    document.getElementById('role').value = user.role || 'manager';
    document.querySelector('#userForm form').action = '/admin/users/edit';
    form.scrollIntoView({ behavior: 'smooth' });
}
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
