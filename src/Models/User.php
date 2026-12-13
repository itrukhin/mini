<?php

declare(strict_types=1);

namespace App\Models;

/**
 * Модель пользователя.
 */
class User
{
    public int $id;
    public string $username;
    public string $passwordHash;
    public string $role; // admin | manager

    public function __construct(array $data = [])
    {
        $this->id = (int) ($data['id'] ?? 0);
        $this->username = $data['username'] ?? '';
        $this->passwordHash = $data['password_hash'] ?? '';
        $this->role = $data['role'] ?? 'admin';
    }

    /**
     * Проверить пароль.
     */
    public function checkPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }

    /**
     * Создать хеш пароля.
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_ARGON2ID);
    }
}
