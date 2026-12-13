<?php

declare(strict_types=1);

/**
 * Маршруты приложения.
 *
 * Формат:
 * [
 *     'path' => '/path',
 *     'method' => 'GET' | 'POST' | '*',
 *     'controller' => Full\Namespace\Controller::class,
 *     'action' => 'methodName',
 * ]
 */

return [
    // ===== Публичная часть =====
    [
        'path' => '/',
        'method' => 'GET',
        'controller' => \App\Controllers\PublicController::class,
        'action' => 'index',
    ],
    [
        'path' => '/tree',
        'method' => 'GET',
        'controller' => \App\Controllers\PublicController::class,
        'action' => 'tree',
    ],
    [
        'path' => '/article',
        'method' => 'GET',
        'controller' => \App\Controllers\PublicController::class,
        'action' => 'show',
    ],
    [
        'path' => '/search',
        'method' => 'GET',
        'controller' => \App\Controllers\PublicController::class,
        'action' => 'search',
    ],

    // ===== Админка =====
    [
        'path' => '/admin',
        'method' => 'GET',
        'controller' => \App\Controllers\AdminController::class,
        'action' => 'dashboard',
    ],
    [
        'path' => '/admin/login',
        'method' => 'GET',
        'controller' => \App\Controllers\AdminController::class,
        'action' => 'loginForm',
    ],
    [
        'path' => '/admin/login',
        'method' => 'POST',
        'controller' => \App\Controllers\AdminController::class,
        'action' => 'login',
    ],
    [
        'path' => '/admin/logout',
        'method' => 'GET',
        'controller' => \App\Controllers\AdminController::class,
        'action' => 'logout',
    ],
    [
        'path' => '/admin/articles',
        'method' => 'GET',
        'controller' => \App\Controllers\AdminController::class,
        'action' => 'articlesList',
    ],
    [
        'path' => '/admin/articles',
        'method' => 'POST',
        'controller' => \App\Controllers\AdminController::class,
        'action' => 'articleCreate',
    ],
    [
        'path' => '/admin/articles/edit',
        'method' => 'POST',
        'controller' => \App\Controllers\AdminController::class,
        'action' => 'articleUpdate',
    ],
    [
        'path' => '/admin/articles/delete',
        'method' => 'POST',
        'controller' => \App\Controllers\AdminController::class,
        'action' => 'articleDelete',
    ],
    [
        'path' => '/admin/users',
        'method' => 'GET',
        'controller' => \App\Controllers\AdminController::class,
        'action' => 'usersList',
    ],
    [
        'path' => '/admin/users',
        'method' => 'POST',
        'controller' => \App\Controllers\AdminController::class,
        'action' => 'userCreate',
    ],
    [
        'path' => '/admin/users/edit',
        'method' => 'POST',
        'controller' => \App\Controllers\AdminController::class,
        'action' => 'userUpdate',
    ],
    [
        'path' => '/admin/users/delete',
        'method' => 'POST',
        'controller' => \App\Controllers\AdminController::class,
        'action' => 'userDelete',
    ],
];
