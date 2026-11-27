# Практическая работа №8 — PHP MVC интернет-магазин

**Дисциплина:** Технологии разработки программного обеспечения  
**Тема:** Модели каталога и источник данных (Product, Category, Repository)

## Результат

Каталог интернет-магазина, в котором:

- данные из `dataset/products.json` и `dataset/categories.json` читаются только в Repository;
- Repository возвращает объекты моделей `Product` и `Category`;
- `CatalogController` получает репозитории через конструктор и передаёт готовые коллекции в View;
- View только выводит данные (цикл по моделям, без чтения файлов);
- есть фильтрация по категории, сортировка по цене/названию, карточка товара и 404.

## Схема MVC (путь запроса)

```
Браузер
   │  GET /catalog?category=1&sort=price
   ▼
public/index.php  (Router + autoload)
   │  создаёт ProductRepository + CategoryRepository
   │  создаёт CatalogController(repos)
   ▼
CatalogController::index()
   │  $products = $productRepository->filter(...)
   │  $categories = $categoryRepository->all()
   │  render('catalog/index', [...])
   ▼
views/catalog/index.php  (только вывод $products / $categories)
   │
   ▼
views/layouts/main.php
```

Контроллер **не** открывает JSON. View **не** знает о файлах. Смена JSON не требует правок View.

## Структура проекта

```
trpo-pr08/
├── public/
│   └── index.php          # точка входа, роутинг, autoload
├── src/
│   ├── Controllers/
│   │   └── CatalogController.php
│   ├── Models/
│   │   ├── Product.php
│   │   └── Category.php
│   └── Repositories/
│       ├── ProductRepository.php
│       └── CategoryRepository.php
├── views/
│   ├── layouts/main.php
│   ├── catalog/index.php
│   ├── catalog/show.php
│   └── not-found.php
├── dataset/
│   ├── products.json
│   ├── categories.json
│   └── catalog_cases.csv
├── docs/
├── .gitignore
└── README.md
```

## Требования

- PHP 8.1+ (используются `readonly`, `match`, named arguments)
- Встроенный сервер PHP (или любой web-сервер с document root = `public/`)

## Запуск

```bash
cd trpo-pr08
php -S localhost:8080 -t public
```

Откройте в браузере:

- http://localhost:8080/catalog
- http://localhost:8080/catalog?category=1&sort=price
- http://localhost:8080/catalog/4
- http://localhost:8080/catalog/999  → 404

## Проверка сценариев из catalog_cases.csv

| case    | category | sort  | expected_min |
|---------|----------|-------|--------------|
| all     |          | name  | 20           |
| books   | 1        | price | 4            |
| unknown | 99       | name  | 0            |

- `/catalog?sort=name` — не меньше 20 товаров
- `/catalog?category=1&sort=price` — товары категории «Книги» (id=1), отсортированы по цене
- `/catalog?category=99` — пустой список / сообщение о неизвестной категории

## Основные возможности

1. **Модель Product** — id, name, price, categoryId, stock + методы `formattedPrice()`, `inStock()`, `stockLabel()`
2. **Модель Category** — id, name
3. **ProductRepository** — `all()`, `findById()`, `filter(?categoryId, sort)`
4. **CategoryRepository** — `all()`, `findById()`
5. **Фильтрация** по `?category=`
6. **Сортировка** по `?sort=name|name_desc|price|price_desc` (сохраняется в URL)
7. **Карточка товара** `/catalog/{id}`
8. **404** при неизвестном id
9. **Namespaces** `App\Controllers`, `App\Models`, `App\Repositories` + `spl_autoload_register`

## Namespace и autoload

```php
spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . '/src/';
    // ...
});
```

## Что показать на защите

- запуск по README
- использование `dataset/products.json` (открыть файл и показать соответствие данных)
- путь: Router → Controller → Repository → Model → View
- ошибочный сценарий: `/catalog/999` или `?category=99`
- историю Git (минимум 5 содержательных коммитов)

## Контрольные ответы (кратко)

1. Входные данные — `dataset/products.json`, `dataset/categories.json`
2. Преобразование в интерфейс — View (`views/catalog/index.php`), данные уже готовые модели
3. Ошибочное состояние — неизвестный id товара, неизвестная категория
4. При росте объёма — вынести фильтры в сервис, добавить кэш, перейти на БД
5. После клонирования: `php -S localhost:8080 -t public`
6. Controller — координация; Model — сущность; View — отображение
7. Router не формирует HTML, чтобы не смешивать маршрутизацию и представление
