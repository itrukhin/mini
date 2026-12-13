<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Services\AuthService;

/**
 * Проверка авторизации для защищённых маршрутов.
 */
class AuthMiddleware
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    /**
     * Проверить авторизацию, перенаправить на логин если не авторизован.
     */
    public function handle(): void
    {
        if (!$this->authService->check()) {
            header('Location: /admin/login');
            exit;
        }
    }

    /**
     * Проверить роль, перенаправить если нет доступа.
     */
    public function authorize(string $role = 'admin'): void
    {
        $this->handle();
        if (!$this->authService->hasRole($role)) {
            http_response_code(403);
            echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>403</title>';
            echo '<style>body{font-family:sans-serif;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;background:#1a1a2e;color:#fff;text-align:center;}h1{font-size:3rem;margin:0}p{color:#888}</style>';
            echo '</head><body><div><h1>403</h1><p>Доступ запрещён</p></div></body></html>';
            exit;
        }
    }
}
