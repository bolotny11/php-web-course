# AI log: лабораторная работа 3 (Symfony 7.4)

## Контекст

Проект: сайт управления заказами и производством бренда кастомной одежды «Нить» (кодовое имя приложения: BizFlow, каталог bizflow/). Версии: Symfony v7.4.20 (LTS), PHP 8.5.10, Composer 2.

## Обязательный запрос ИИ-агенту

Ты - senior Symfony developer.

Проанализируй текущий чистый Symfony-проект.

Нужно реализовать: /, /health, /dashboard, /customers, /customers/{id}, /orders, /orders/{id}

Требования: контроллеры должны быть тонкими; маршруты - преимущественно PHP attributes; для id использовать route requirement; HTTP status codes должны быть корректными.

Сначала составь план файлов. Затем реализуй по шагам. После каждой группы изменений запускай подходящую Symfony-команду проверки.

## План файлов

- src/Domain/OrderStatus.php: enum этапов производства (принят, в производстве, контроль качества, готов, отправлен)
- src/Http/ApiResponse.php: JSON-ответ без экранирования кириллицы
- src/Service/CustomerService.php, OrderService.php, DashboardService.php: логика и тестовые данные (контроллеры только принимают запрос и возвращают Response)
- src/Controller/HomeController.php: /, /dashboard, обработчики /about и /contacts
- src/Controller/HealthController.php: /health, /request-info
- src/Controller/CustomerController.php: /customers, /customers/{id}
- src/Controller/OrderController.php: /orders, /orders/{id}
- templates/page.html.twig: общий шаблон HTML-страниц
- config/routes.yaml: маршрут /about (YAML)
- config/routes/contacts.php: маршрут /contacts (PHP-конфигурация)
- tests/Controller/RoutesTest.php: functional tests
- docs/lab03-routes.txt: результат php bin/console debug:router

## Ход работы и проверки

1. Песочница sandbox/php-basics (три учебных файла из части 1). Проверка: php -l для каждого файла, запуск 01-procedural.php и 03-oop.php, открытие 02-web.php через php -S.
2. Создание проекта: composer create-project symfony/skeleton:"7.4.*" bizflow, затем composer require webapp. Проверка: php bin/console about показал Symfony v7.4.20.
3. Данные и сервисы. Проверки: php -l по всем файлам, php bin/console lint:container (OK), быстрая проверка данных через php -r (5 клиентов, 8 заказов, 1 заказ в статусе ready).
4. Контроллеры, маршруты, шаблон. Проверки: php -l, lint:yaml config, lint:twig templates, lint:container (все OK), php bin/console debug:router, ручная проверка кодов ответа через curl.
5. Functional tests (symfony/test-pack, WebTestCase) для /, /health, /customers/1, /unknown-url и дополнительных случаев. Проверка: php bin/phpunit.

## Решения

- Для id задано требование [1-9]\d{0,8}: только положительные целые до 9 цифр. Адреса /customers/abc и /customers/0 не подходят под маршрут и дают 404.
- Некорректный запрос: GET /orders?status=bad возвращает 400 и список допустимых статусов.
- Отсутствующий клиент или заказ: 404 и JSON с описанием ошибки.
- /request-info возвращает только метод, путь, query и User-Agent. Cookie и Authorization не выводятся.
- Один маршрут описан в YAML (/about), один в PHP-конфигурации (/contacts), остальные атрибутами #[Route].
- Пока данные хранятся в сервисах (без базы данных): работа с БД в Symfony будет в следующих лабораторных.

## Проблемы по ходу работы

- Каталог bizflow/ не был пустым (файл .gitkeep), поэтому composer create-project его не принимал. Файл удалён перед установкой.
- В корневом .gitignore правило .env скрывало и bizflow/.env, который Symfony хранит в репозитории. Правило сужено до /plain-php/.env.

## Критерии приемки

- [x] Symfony 7.4 запускается
- [x] реализованы требуемые маршруты
- [x] используются route attributes
- [x] имеется YAML route
- [x] имеется PHP-configured route
- [x] route parameters валидируются
- [x] контроллеры возвращают корректные Response
- [x] работают 404
- [x] functional tests проходят
- [x] имеется AI log
