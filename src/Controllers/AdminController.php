<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Middleware\AuthMiddleware;
use App\Models\Article;
use App\Models\User;
use App\Services\AuthService;
use App\Services\DataService;
use App\Services\MarkdownParser;

/**
 * Админ-панель.
 */
class AdminController
{
    private DataService $dataService;
    private AuthService $authService;
    private MarkdownParser $markdown;
    private AuthMiddleware $authMiddleware;

    public function __construct()
    {
        $this->dataService = new DataService();
        $this->authService = new AuthService();
        $this->markdown = new MarkdownParser();
        $this->authMiddleware = new AuthMiddleware();

        // Инициализация дефолтного админа при первом запуске
        $this->authService->createDefaultAdmin();
    }

    /**
     * Дашборд.
     */
    public function dashboard(): void
    {
        $this->authMiddleware->handle();

        $articles = $this->dataService->read('articles.json');
        $users = $this->dataService->read('users.json');
        $published = count(array_filter($articles, fn ($a) => ($a['status'] ?? 'draft') === 'published'));
        $drafts = count(array_filter($articles, fn ($a) => ($a['status'] ?? 'draft') === 'draft'));

        $this->render('Admin/dashboard', [
            'totalArticles' => count($articles),
            'published' => $published,
            'drafts' => $drafts,
            'totalUsers' => count($users),
        ]);
    }

    /**
     * Форма входа.
     */
    public function loginForm(): void
    {
        if ($this->authService->check()) {
            header('Location: /admin');
            exit;
        }
        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);
        $this->render('Admin/login', ['error' => $error]);
    }

    /**
     * Обработка входа.
     */
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /admin/login');
            exit;
        }

        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if ($this->authService->login($username, $password)) {
            header('Location: /admin');
            exit;
        }

        $_SESSION['login_error'] = 'Неверное имя пользователя или пароль';
        header('Location: /admin/login');
        exit;
    }

    /**
     * Выход.
     */
    public function logout(): void
    {
        $this->authService->logout();
        header('Location: /admin/login');
        exit;
    }

    /**
     * Список статей.
     */
    public function articlesList(): void
    {
        $this->authMiddleware->handle();

        $articles = $this->dataService->read('articles.json');
        usort($articles, fn ($a, $b) => strtotime($b['createdAt']) <=> strtotime($a['createdAt']));

        // Добавить глубину для select
        $flatArticles = $this->addDepth($articles, null, 0);

        // Построить дерево для отображения
        $tree = $this->buildTree($articles, null);

        $this->render('Admin/articles', [
            'articles' => $tree,
            'flatArticles' => $flatArticles,
        ]);
    }

    /**
     * Создание статьи.
     */
    public function articleCreate(): void
    {
        $this->authMiddleware->handle();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /admin/articles');
            exit;
        }

        $title = trim($_POST['title'] ?? '');
        $content = $_POST['content'] ?? '';
        $parentId = $_POST['parentId'] ?? null;
        $status = $_POST['status'] ?? 'draft';

        if (!$title) {
            $_SESSION['error'] = 'Заголовок обязателен';
            header('Location: /admin/articles');
            exit;
        }

        $slug = Article::generateSlug($title);

        // Проверить уникальность slug
        $existing = $this->dataService->read('articles.json');
        $counter = 1;
        $originalSlug = $slug;
        foreach ($existing as $a) {
            if (($a['slug'] ?? '') === $slug) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        $this->dataService->create('articles.json', [
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'parentId' => $parentId ?: null,
            'status' => $status,
            'authorId' => $this->authService->currentUser()?->id,
        ]);

        $_SESSION['success'] = 'Статья создана';
        header('Location: /admin/articles');
        exit;
    }

    /**
     * Обновление статьи.
     */
    public function articleUpdate(): void
    {
        $this->authMiddleware->handle();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /admin/articles');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $content = $_POST['content'] ?? '';
        $parentId = $_POST['parentId'] ?? null;
        $status = $_POST['status'] ?? 'draft';

        if (!$title) {
            $_SESSION['error'] = 'Заголовок обязателен';
            header('Location: /admin/articles');
            exit;
        }

        $slug = Article::generateSlug($title);

        $this->dataService->update('articles.json', $id, [
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'parentId' => $parentId ?: null,
            'status' => $status,
        ]);

        $_SESSION['success'] = 'Статья обновлена';
        header('Location: /admin/articles');
        exit;
    }

    /**
     * Удаление статьи.
     */
    public function articleDelete(): void
    {
        $this->authMiddleware->handle();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /admin/articles');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $this->dataService->delete('articles.json', $id);

        $_SESSION['success'] = 'Статья удалена';
        header('Location: /admin/articles');
        exit;
    }

    /**
     * Список пользователей.
     */
    public function usersList(): void
    {
        $this->authMiddleware->authorize('admin');

        $users = $this->dataService->read('users.json');
        usort($users, fn ($a, $b) => (int) ($a['id'] ?? 0) <=> (int) ($b['id'] ?? 0));

        $this->render('Admin/users', [
            'users' => $users,
        ]);
    }

    /**
     * Создание пользователя.
     */
    public function userCreate(): void
    {
        $this->authMiddleware->authorize('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /admin/users');
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'manager';

        if (!$username || !$password) {
            $_SESSION['error'] = 'Заполните все поля';
            header('Location: /admin/users');
            exit;
        }

        // Проверить уникальность
        $existing = $this->dataService->read('users.json');
        foreach ($existing as $u) {
            if ($u['username'] === $username) {
                $_SESSION['error'] = 'Пользователь с таким именем уже существует';
                header('Location: /admin/users');
                exit;
            }
        }

        $this->dataService->create('users.json', [
            'username' => $username,
            'password_hash' => User::hashPassword($password),
            'role' => $role,
        ]);

        $_SESSION['success'] = 'Пользователь создан';
        header('Location: /admin/users');
        exit;
    }

    /**
     * Обновление пользователя.
     */
    public function userUpdate(): void
    {
        $this->authMiddleware->authorize('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /admin/users');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'manager';

        if (!$username) {
            $_SESSION['error'] = 'Имя пользователя обязательно';
            header('Location: /admin/users');
            exit;
        }

        $update = [
            'username' => $username,
            'role' => $role,
            'updatedAt' => date('Y-m-d H:i:s'),
        ];

        if ($password) {
            $update['password_hash'] = User::hashPassword($password);
        }

        $this->dataService->update('users.json', $id, $update);

        $_SESSION['success'] = 'Пользователь обновлён';
        header('Location: /admin/users');
        exit;
    }

    /**
     * Удаление пользователя.
     */
    public function userDelete(): void
    {
        $this->authMiddleware->authorize('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /admin/users');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);

        // Нельзя удалить себя
        $currentUser = $this->authService->currentUser();
        if ($currentUser && $currentUser->id === $id) {
            $_SESSION['error'] = 'Нельзя удалить текущего пользователя';
            header('Location: /admin/users');
            exit;
        }

        $this->dataService->delete('users.json', $id);

        $_SESSION['success'] = 'Пользователь удалён';
        header('Location: /admin/users');
        exit;
    }

    /**
     * Построить дерево статей.
     */
    private function buildTree(array $articles, ?int $parentId): array
    {
        $tree = [];
        foreach ($articles as $article) {
            if (($article['parentId'] ?? null) === $parentId) {
                $children = $this->buildTree($articles, (int) $article['id']);
                $article['children'] = $children;
                $tree[] = $article;
            }
        }
        return $tree;
    }

    /**
     * Добавить глубину для flat-списка.
     */
    private function addDepth(array $articles, ?int $parentId, int $depth): array
    {
        $result = [];
        foreach ($articles as $article) {
            if (($article['parentId'] ?? null) === $parentId) {
                $a = $article;
                $a['_depth'] = $depth;
                $result[] = $a;
                $result = array_merge($result, $this->addDepth($articles, (int) $article['id'], $depth + 1));
            }
        }
        return $result;
    }

    /**
     * Рендер представления.
     */
    private function render(string $view, array $data = []): void
    {
        extract($data);
        $viewPath = __DIR__ . '/../Views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            http_response_code(500);
            echo "View not found: $view";
            exit;
        }
        require $viewPath;
    }
}
