<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;

/**
 * Авторизация через PHP-сессии.
 */
class AuthService
{
    private DataService $dataService;

    public function __construct()
    {
        $this->dataService = new DataService();
    }

    /**
     * Выполнить вход.
     */
    public function login(string $username, string $password): bool
    {
        $users = $this->dataService->read('users.json');
        foreach ($users as $userData) {
            if ($userData['username'] === $username) {
                $user = new User($userData);
                if ($user->checkPassword($password)) {
                    $_SESSION['user_id'] = $user->id;
                    $_SESSION['user_role'] = $user->role;
                    $_SESSION['logged_in'] = true;
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * Выполнить выход.
     */
    public function logout(): void
    {
        session_destroy();
        session_start();
        $_SESSION = [];
    }

    /**
     * Проверить авторизацию.
     */
    public function check(): bool
    {
        return (bool) ($_SESSION['logged_in'] ?? false);
    }

    /**
     * Получить текущего пользователя.
     */
    public function currentUser(): ?User
    {
        if (!$this->check()) {
            return null;
        }
        $users = $this->dataService->read('users.json');
        foreach ($users as $userData) {
            if ((int) $userData['id'] === (int) ($_SESSION['user_id'] ?? 0)) {
                return new User($userData);
            }
        }
        return null;
    }

    /**
     * Проверить роль.
     */
    public function hasRole(string $role): bool
    {
        return ($role === 'admin' && ($_SESSION['user_role'] ?? '') === 'admin');
    }

    /**
     * Создать дефолтного админа.
     */
    public function createDefaultAdmin(): void
    {
        $users = $this->dataService->read('users.json');
        foreach ($users as $user) {
            if ($user['username'] === 'admin') {
                return; // Уже создан
            }
        }
        // Создаём вручную, чтобы не генерировать auto ID
        $maxId = 0;
        foreach ($users as $user) {
            if ((int) ($user['id'] ?? 0) > $maxId) {
                $maxId = (int) $user['id'];
            }
        }
        $users[] = [
            'id' => $maxId + 1,
            'username' => 'admin',
            'password_hash' => User::hashPassword('admin123'),
            'role' => 'admin',
            'createdAt' => date('Y-m-d H:i:s'),
            'updatedAt' => date('Y-m-d H:i:s'),
        ];
        $this->dataService->write('users.json', $users);
    }
}
