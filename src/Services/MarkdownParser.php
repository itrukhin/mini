<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Парсер Markdown → HTML.
 * Без внешних зависимостей — базовый парсер на regex.
 */
class MarkdownParser
{
    /**
     * Конвертировать Markdown в HTML.
     */
    public function parse(string $markdown): string
    {
        $html = $markdown;

        // HTML-экранирование контента (кроме markdown-разметки)
        // Сначала экранируем HTML, потом применяем markdown
        // Но нам нужно сохранить HTML-теги, которые пользователь может вставить
        // Поэтому используем более осторожный подход

        // Блоки кода (```code```)
        $html = preg_replace('/```(\w*)\s*\n(.*?)```/s', '<pre><code class="language-$1">$2</code></pre>', $html);

        // Заголовки
        $html = preg_replace('/^######\s+(.+)$/m', '<h6>$1</h6>', $html);
        $html = preg_replace('/^#####\s+(.+)$/m', '<h5>$1</h5>', $html);
        $html = preg_replace('/^####\s+(.+)$/m', '<h4>$1</h4>', $html);
        $html = preg_replace('/^###\s+(.+)$/m', '<h3>$1</h3>', $html);
        $html = preg_replace('/^##\s+(.+)$/m', '<h2>$1</h2>', $html);
        $html = preg_replace('/^#\s+(.+)$/m', '<h1>$1</h1>', $html);

        // Горизонтальная линия
        $html = preg_replace('/^---+$/m', '<hr>', $html);

        // Цитаты
        $html = preg_replace('/^>\s+(.+)$/m', '<blockquote>$1</blockquote>', $html);

        // Жирный и курсив
        $html = preg_replace('/\*\*\*(.+?)\*\*\*/s', '<strong><em>$1</em></strong>', $html);
        $html = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $html);
        $html = preg_replace('/\*(.+?)\*/s', '<em>$1</em>', $html);
        $html = preg_replace('/~~(.+?)~~/s', '<del>$1</del>', $html);

        // Ссылки [text](url)
        $html = preg_replace('/\[(.+?)\]\((.+?)\)/s', '<a href="$2">$1</a>', $html);

        // Изображения ![alt](url)
        $html = preg_replace('/!\[(.+?)\]\((.+?)\)/s', '<img src="$2" alt="$1">', $html);

        // Списки с дефисом
        $html = preg_replace('/^[\-\*]\s+(.+)$/m', '<li>$1</li>', $html);
        $html = preg_replace('/((<li>.*<\/li>\n?)+)/s', '<ul>$1</ul>', $html);

        // Нумерованные списки
        $html = preg_replace('/^\d+\.\s+(.+)$/m', '<li>$1</li>', $html);
        $html = preg_replace('/((<li>.*<\/li>\n?)+)/s', '<ol>$1</ol>', $html);

        // Абзацы — оборачиваем строки в <p>
        $lines = explode("\n", $html);
        $result = [];
        $inBlock = false;
        $paragraph = [];

        foreach ($lines as $line) {
            $isBlockTag = preg_match('/^<(h[1-6]|ul|ol|li|blockquote|pre|hr|div)/i', $line);
            $isCloseBlockTag = preg_match('/^<\/(h[1-6]|ul|ol|blockquote|pre|div)>$/i', $line);

            if ($isBlockTag || $isCloseBlockTag || $line === '<hr>') {
                if (!empty($paragraph)) {
                    $result[] = '<p>' . implode(' ', $paragraph) . '</p>';
                    $paragraph = [];
                }
                $result[] = $line;
            } elseif (trim($line) === '') {
                if (!empty($paragraph)) {
                    $result[] = '<p>' . implode(' ', $paragraph) . '</p>';
                    $paragraph = [];
                }
            } else {
                $paragraph[] = $line;
            }
        }

        if (!empty($paragraph)) {
            $result[] = '<p>' . implode(' ', $paragraph) . '</p>';
        }

        $html = implode("\n", $result);

        return $html;
    }

    /**
     * Очистить от HTML для превью.
     */
    public function stripForPreview(string $markdown): string
    {
        $html = $this->parse($markdown);
        return strip_tags($html);
    }
}
