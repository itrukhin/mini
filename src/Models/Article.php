<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Модель статьи.
 */
class Article
{
    public int $id;
    public string $title;
    public string $slug;
    public string $content;
    public ?int $parentId;
    public string $status; // draft | published
    public string $createdAt;
    public string $updatedAt;
    public ?string $authorId;

    public function __construct(array $data = [])
    {
        $this->id = (int) ($data['id'] ?? 0);
        $this->title = $data['title'] ?? '';
        $this->slug = $data['slug'] ?? '';
        $this->content = $data['content'] ?? '';
        $this->parentId = $data['parentId'] ?? null;
        $this->status = $data['status'] ?? 'draft';
        $this->createdAt = $data['createdAt'] ?? date('Y-m-d H:i:s');
        $this->updatedAt = $data['updatedAt'] ?? date('Y-m-d H:i:s');
        $this->authorId = $data['authorId'] ?? null;
    }

    /**
     * Сгенерировать slug из заголовка.
     */
    public static function generateSlug(string $title): string
    {
        $slug = mb_strtolower(trim($title));
        // Replace Cyrillic with transliteration
        $cyrillic = ['а', 'б', 'в', 'г', 'д', 'е', 'ё', 'ж', 'з', 'и', 'й', 'к', 'л', 'м', 'н', 'о', 'п', 'р', 'с', 'т', 'у', 'ф', 'х', 'ц', 'ч', 'ш', 'щ', 'ъ', 'ы', 'ь', 'э', 'ю', 'я', 'А', 'Б', 'В', 'Г', 'Д', 'Е', 'Ё', 'Ж', 'З', 'И', 'Й', 'К', 'Л', 'М', 'Н', 'О', 'П', 'Р', 'С', 'Т', 'У', 'Ф', 'Х', 'Ц', 'Ч', 'Ш', 'Щ', 'Ъ', 'Ы', 'Ь', 'Э', 'Ю', 'Я'];
        $latin = ['a', 'b', 'v', 'g', 'd', 'e', 'yo', 'zh', 'z', 'i', 'y', 'k', 'l', 'm', 'n', 'o', 'p', 'r', 's', 't', 'u', 'f', 'kh', 'ts', 'ch', 'sh', 'shch', '', 'y', '', 'e', 'yu', 'ya', 'A', 'B', 'V', 'G', 'D', 'E', 'Yo', 'Zh', 'Z', 'I', 'Y', 'K', 'L', 'M', 'N', 'O', 'P', 'R', 'S', 'T', 'U', 'F', 'Kh', 'Ts', 'Ch', 'Sh', 'Shch', '', 'Y', '', 'E', 'Yu', 'Ya'];
        $slug = str_replace($cyrillic, $latin, $slug);
        $slug = preg_replace('/[^a-z0-9\-_]/', '', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        return trim($slug, '-');
    }

    /**
     * Получить превью контента.
     */
    public function getPreview(int $length = 200): string
    {
        $text = strip_tags($this->content);
        if (mb_strlen($text) <= $length) {
            return $text;
        }
        return mb_substr($text, 0, $length) . '...';
    }

    /**
     * Получить дату в читаемом формате.
     */
    public function getFormattedDate(string $format = 'd.m.Y'): string
    {
        return date($format, strtotime($this->createdAt));
    }
}
