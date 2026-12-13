<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\DataService;
use App\Services\MarkdownParser;

/**
 * Публичные страницы.
 */
class PublicController
{
    private DataService $dataService;
    private MarkdownParser $markdown;

    public function __construct()
    {
        $this->dataService = new DataService();
        $this->markdown = new MarkdownParser();
    }

    /**
     * Список статей (главная).
     */
    public function index(): void
    {
        $articles = $this->dataService->read('articles.json');
        $perPage = 20;
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $offset = ($page - 1) * $perPage;

        // Фильтр по родительской статье
        $parentId = $_GET['parent'] ?? null;
        if ($parentId) {
            $articles = array_values(array_filter($articles, fn ($a) => (string) ($a['parentId'] ?? '') === (string) $parentId));
        }

        // Только опубликованные
        $articles = array_values(array_filter($articles, fn ($a) => ($a['status'] ?? 'draft') === 'published'));

        // Сортировка по дате (новые первые)
        usort($articles, fn ($a, $b) => strtotime($b['createdAt']) <=> strtotime($a['createdAt']));

        $total = count($articles);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $articles = array_slice($articles, $offset, $perPage);

        $this->render('Public/index', [
            'articles' => $articles,
            'page' => $page,
            'totalPages' => $totalPages,
            'parentId' => $parentId,
        ]);
    }

    /**
     * Древовидная навигация.
     */
    public function tree(): void
    {
        $articles = $this->dataService->read('articles.json');
        $articles = array_values(array_filter($articles, fn ($a) => ($a['status'] ?? 'draft') === 'published'));

        $tree = $this->buildTree($articles, null);

        $this->render('Public/tree', [
            'tree' => $tree,
        ]);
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
     * Просмотр статьи.
     */
    public function show(): void
    {
        $slug = $_GET['slug'] ?? '';
        if (!$slug) {
            header('Location: /');
            exit;
        }

        $articles = $this->dataService->read('articles.json');
        $article = null;
        foreach ($articles as $a) {
            if (($a['slug'] ?? '') === $slug && ($a['status'] ?? 'draft') === 'published') {
                $article = $a;
                break;
            }
        }

        if (!$article) {
            http_response_code(404);
            echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>404</title>';
            echo '<style>body{font-family:sans-serif;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;background:#0f0c29;color:#fff;text-align:center;}h1{font-size:3rem;margin:0}p{color:#888}</style>';
            echo '</head><body><div><h1>Статья не найдена</h1><p><a href="/" style="color:#667eea">На главную</a></p></div></body></html>';
            exit;
        }

        // Получить родительскую и дочерние статьи
        $parent = null;
        $children = [];
        if ($article['parentId'] ?? null) {
            foreach ($articles as $a) {
                if ((string) ($a['id'] ?? '') === (string) ($article['parentId'] ?? '')) {
                    $parent = $a;
                }
            }
            $children = array_values(array_filter($articles, fn ($a) => ($a['parentId'] ?? null) === (int) $article['id']));
        }

        $content = $this->markdown->parse($article['content'] ?? '');

        $this->render('Public/article', [
            'article' => $article,
            'content' => $content,
            'parent' => $parent,
            'children' => $children,
        ]);
    }

    /**
     * Поиск по статьям.
     */
    public function search(): void
    {
        $query = $_GET['q'] ?? '';
        $articles = [];
        if ($query) {
            $all = $this->dataService->read('articles.json');
            $queryLower = mb_strtolower($query);
            $articles = array_values(array_filter($all, function ($a) use ($queryLower) {
                if (($a['status'] ?? 'draft') !== 'published') {
                    return false;
                }
                $title = mb_strtolower($a['title'] ?? '');
                $content = mb_strtolower($a['content'] ?? '');
                return str_contains($title, $queryLower) || str_contains($content, $queryLower);
            }));
            usort($articles, fn ($a, $b) => strtotime($b['createdAt']) <=> strtotime($a['createdAt']));
        }

        $this->render('Public/search', [
            'articles' => $articles,
            'query' => $query,
        ]);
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
