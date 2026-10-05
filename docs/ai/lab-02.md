# AI log — Лабораторная работа 2

## Запрос 1: ИИ как database architect

**Промпт:**
> Ты — database architect. Проанализируй предметную область: Customer ->
> Order -> OrderItem. Предложи нормализованную реляционную схему MySQL.
> Требования: внешние ключи; индексы; уникальный email; денежные значения
> без float; транзакционное создание заказа. Покажи DDL и обоснуй только
> те индексы, которые действительно нужны.

**Ответ (сжато):**
Три таблицы в 3NF: `customers` (1) → `orders` (много) → `order_items`
(много). Деньги — `INT` в центах (`total_cents`, `price_cents`), без
`FLOAT/DOUBLE`, чтобы не накапливалась ошибка округления. Внешние ключи:
`orders.customer_id → customers.id`, `order_items.order_id → orders.id`,
оба `ON DELETE CASCADE ON UPDATE CASCADE` — при удалении клиента корректно
удаляются его заказы и позиции, без «осиротевших» строк.

Индексы:
- `UNIQUE (email)` на `customers` — нужен по требованию (уникальность) и
  как побочный эффект даёт быстрый поиск по email (`findByEmail`), который
  используется на каждый запрос логина/проверки дубля.
- Отдельные индексы на `orders.customer_id` и `order_items.order_id`
  специально **не** добавлялись — InnoDB создаёт индекс на колонке
  внешнего ключа автоматически, добавлять его вручную ещё раз избыточно.
- Больше никаких индексов не предлагается: таблицы небольшие
  (учебный проект), а лишние индексы замедляют INSERT/UPDATE без пользы
  для чтения.

Транзакционность заказа: `INSERT` в `orders`, затем цикл `INSERT` в
`order_items` — всё в одной транзакции (`beginTransaction`/`commit`,
`rollBack` при любой ошибке), чтобы никогда не оказалось заказа без
позиций или позиций без заказа.

DDL — см. `sql/schema.sql`.

## Запрос 2: ИИ как специалист по безопасности PHP/MySQL

**Промпт:**
> Ты — специалист по безопасности PHP/MySQL. Проанализируй весь слой
> доступа к данным текущего проекта. Найди: SQL injection; динамическую
> конкатенацию SQL; утечку database credentials; небезопасную обработку
> исключений; отсутствие транзакций; ошибочное управление
> commit/rollback. Особое внимание удели PDO и MySQLi prepared
> statements. Сначала перечисли проблемы. После этого предложи патч.

**Найденные риски (на этапе проектирования, до написания кода) и как они закрыты в реализации:**

1. **SQL injection / конкатенация SQL.**
   Риск: сборка запроса вида `"...WHERE email = '$email'"`.
   Патч: во всех репозиториях (`PdoCustomerRepository`,
   `MysqliCustomerRepository`, `PdoOrderRepository`,
   `MysqliOrderRepository`, обе `ReportsRepository`) значения передаются
   только через `:named`-параметры PDO или `?`-плейсхолдеры
   MySQLi (`bind_param`). Единственное место, где число подставляется в
   текст запроса напрямую — `LIMIT` в `topCustomersByTurnover` — но туда
   попадает только `int`, приведённый через `(int)` и `max(1, ...)`,
   пользовательская строка попасть не может.

2. **Утечка credentials.**
   Риск: пароль/хост БД в Git или в сообщении об ошибке пользователю.
   Патч: пароль читается только из `.env` (не коммитится, есть
   `.env.example` без реальных значений); `PdoConnectionFactory` и
   `MysqliConnectionFactory` при ошибке подключения бросают
   `RuntimeException` с текстом «Не удалось подключиться к базе данных.» —
   без DSN, без пароля, без `getMessage()` исходного исключения.

3. **Небезопасная обработка исключений.**
   Риск: `catch` печатает `$e->getMessage()` или stack trace прямо в
   ответ API. Патч: `RepositoryException` — единственное, что видят
   контроллеры; исходное исключение PDO/mysqli сохраняется только в
   `$previous` (для внутреннего логирования при необходимости), в JSON-
   ответ уходит только заранее заданный текст на русском.

4. **Отсутствие транзакций / ошибочный commit/rollback.**
   Риск: `orders` создан, а один из `order_items` не вставился —
   получаем «заказ без позиций» или частично несогласованные данные.
   Патч: `createWithItems()` в обеих реализациях оборачивает вставку
   заказа и всех позиций в `beginTransaction()/commit()`, а любой
   `Throwable` из блока — в `rollBack()`/`rollback()` до повторного
   броска исключения. Тестами это напрямую не покрыто (нужен реальный
   сбой на середине цикла), но структура кода гарантирует «всё или
   ничего» на уровне транзакции БД.

5. **PDO/MySQLi prepared statements.**
   Проверено, что в PDO используется `PDO::ATTR_EMULATE_PREPARES => false`
   (запросы действительно готовятся на сервере MySQL, а не эмулируются
   клиентом), а в MySQLi включён `mysqli_report(MYSQLI_REPORT_ERROR |
   MYSQLI_REPORT_STRICT)`, чтобы ошибки не проглатывались молча.

**Тест на инъекцию:** `tests/CustomerRepositorySqlInjectionTest.php`
передаёт в `findByEmail()` строку `' OR 1=1 --` и проверяет, что метод
возвращает `null`, а `findAll()` по прежнему видит только 3 реальных
клиента — то есть строка не изменила структуру запроса.

## Самопроверка
```bash
composer validate
php -l public/index.php
vendor/bin/phpunit
```

## Чек-лист приёмки
- [x] создана реляционная БД (`bizflow`, `sql/schema.sql`)
- [x] имеются внешние ключи (`fk_orders_customer`, `fk_items_order`)
- [x] работает PDO (`PdoCustomerRepository`, `PdoOrderRepository`, `PdoReportsRepository`)
- [x] работает MySQLi (`MysqliCustomerRepository`, `MysqliOrderRepository`, `MysqliReportsRepository`)
- [x] реализован общий интерфейс репозитория (`CustomerRepositoryInterface`, `OrderRepositoryInterface`, `ReportsRepositoryInterface`)
- [x] prepared statements используются в обоих вариантах
- [x] реализована транзакция заказа (`createWithItems`, rollback при ошибке)
- [x] тест SQL injection проходит
- [x] пароли отсутствуют в Git (`.env` в `.gitignore`, только `.env.example` в репозитории)
- [x] имеется AI log (этот файл)

## Тег
```bash
git tag lab-02
```
