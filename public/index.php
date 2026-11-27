<?php

declare(strict_types=1);

/**
 * Точка входа приложения.
 * Простой роутинг + автозагрузка классов.
 */

// Автозагрузка через spl_autoload_register (namespace App\...)
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . '/src/';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';

    if (is_file($file)) {
        require $file;
    }
});

use App\Controllers\CatalogController;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;

// Пути к dataset (относительно корня проекта)
$basePath = dirname(__DIR__);
$productsFile = $basePath . '/dataset/products.json';
$categoriesFile = $basePath . '/dataset/categories.json';

// Внедрение зависимостей
$productRepository = new ProductRepository($productsFile);
$categoryRepository = new CategoryRepository($categoriesFile);
$controller = new CatalogController($productRepository, $categoryRepository);

// Простой роутер
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = rtrim((string) $uri, '/') ?: '/';

// Поддержка запуска через встроенный сервер PHP из папки public
// и через относительные пути
$path = $uri;

// Нормализация: убираем возможный префикс /index.php
if (str_starts_with($path, '/index.php')) {
    $path = substr($path, strlen('/index.php')) ?: '/';
}

if ($path === '/' || $path === '/catalog') {
    $controller->index();
    exit;
}

// /catalog/{id}
if (preg_match('#^/catalog/(\d+)$#', $path, $matches)) {
    $controller->show((int) $matches[1]);
    exit;
}

// 404
http_response_code(404);
$message = 'Запрошенная страница не найдена.';
ob_start();
require dirname(__DIR__) . '/views/not-found.php';
$content = ob_get_clean();
require dirname(__DIR__) . '/views/layouts/main.php';
