# Mini

Современное веб-приложение на PHP.

## Требования

- PHP 8.2+
- Composer

## Установка

```bash
composer install
```

## Запуск

Используйте встроенный PHP-сервер:

```bash
php -S localhost:8080 -t public
```

Затем откройте [http://localhost:8080](http://localhost:8080) в браузере.

## Структура проекта

```
mini/
├── config/       # Конфигурационные файлы
├── public/       # Корень веб-сервера (публичные файлы)
├── src/          # Исходный код приложения
├── storage/      # Хранение данных (логирование, кэш)
├── tests/        # Тесты
├── composer.json
└── README.md
```

## Лицензия

[MIT](LICENSE)
