<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Работа с JSON-файлами как с хранилищем данных.
 */
class DataService
{
    private string $dataDir;

    public function __construct()
    {
        $this->dataDir = dirname(__DIR__) . '/storage/data';
        if (!is_dir($this->dataDir)) {
            mkdir($this->dataDir, 0755, true);
        }
    }

    /**
     * Получить путь к JSON-файлу.
     */
    private function getPath(string $file): string
    {
        return $this->dataDir . '/' . $file;
    }

    /**
     * Прочитать JSON-файл, вернуть массив.
     */
    public function read(string $file): array
    {
        $path = $this->getPath($file);
        if (!file_exists($path)) {
            return [];
        }
        $content = file_get_contents($path);
        $data = json_decode($content, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return [];
        }
        return is_array($data) ? $data : [];
    }

    /**
     * Записать массив в JSON-файл.
     */
    public function write(string $file, array $data): bool
    {
        $path = $this->getPath($file);
        $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        if ($json === false) {
            return false;
        }
        return file_put_contents($path, $json) !== false;
    }

    /**
     * Получить все записи.
     */
    public function getAll(string $file): array
    {
        return $this->read($file);
    }

    /**
     * Получить запись по ID.
     */
    public function findById(string $file, string|int $id): ?array
    {
        $records = $this->read($file);
        foreach ($records as $record) {
            if ((string) $record['id'] === (string) $id) {
                return $record;
            }
        }
        return null;
    }

    /**
     * Создать новую запись.
     */
    public function create(string $file, array $data): array
    {
        $records = $this->read($file);
        $data['id'] = $this->generateId($records);
        $data['createdAt'] = date('Y-m-d H:i:s');
        $data['updatedAt'] = date('Y-m-d H:i:s');
        $records[] = $data;
        $this->write($file, $records);
        return $data;
    }

    /**
     * Обновить запись.
     */
    public function update(string $file, string|int $id, array $data): ?array
    {
        $records = $this->read($file);
        foreach ($records as $index => $record) {
            if ((string) $record['id'] === (string) $id) {
                $records[$index] = array_merge($record, $data, ['updatedAt' => date('Y-m-d H:i:s')]);
                $this->write($file, $records);
                return $records[$index];
            }
        }
        return null;
    }

    /**
     * Удалить запись.
     */
    public function delete(string $file, string|int $id): bool
    {
        $records = $this->read($file);
        $filtered = array_values(array_filter($records, function ($record) use ($id) {
            return (string) $record['id'] !== (string) $id;
        }));
        if (count($filtered) === count($records)) {
            return false;
        }
        return $this->write($file, $filtered);
    }

    /**
     * Сгенерировать уникальный ID.
     */
    private function generateId(array $records): int
    {
        if (empty($records)) {
            return 1;
        }
        $maxId = max(array_map(fn ($r) => (int) ($r['id'] ?? 0), $records));
        return $maxId + 1;
    }

    /**
     * Поиск записей по полю и значению.
     */
    public function findBy(string $file, string $field, mixed $value): array
    {
        $records = $this->read($file);
        return array_values(array_filter($records, function ($record) use ($field, $value) {
            return ($record[$field] ?? null) === $value;
        }));
    }

    /**
     * Поиск по заголовку и содержимому (полнотекстовый).
     */
    public function search(string $file, string $query): array
    {
        $records = $this->read($file);
        $query = mb_strtolower($query);
        if (empty($query)) {
            return [];
        }
        return array_values(array_filter($records, function ($record) use ($query) {
            $title = mb_strtolower($record['title'] ?? '');
            $content = mb_strtolower($record['content'] ?? '');
            return str_contains($title, $query) || str_contains($content, $query);
        }));
    }
}
