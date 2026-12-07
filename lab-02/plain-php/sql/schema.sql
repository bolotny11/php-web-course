-- bizflow: реляционная схема Customer -> Order -> OrderItem
-- Деньги хранятся в центах (INT), без FLOAT/DOUBLE, чтобы избежать ошибок округления.

CREATE DATABASE IF NOT EXISTS bizflow CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bizflow;

-- Таблица клиентов
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_customers_email UNIQUE (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Индекс: уникальный email нужен для быстрого поиска клиента по email
-- (findByEmail) и чтобы БД сама гарантировала отсутствие дублей — это
-- дешевле и надёжнее, чем проверять дубли из PHP-кода.

-- Таблица заказов
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'new',
    total_cents INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_customer
        FOREIGN KEY (customer_id) REFERENCES customers(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Отдельный индекс на customer_id не добавляем: InnoDB автоматически
-- создаёт индекс на колонке внешнего ключа, и он уже покрывает
-- "заказы клиента" / "сумма заказов клиента" / "количество заказов клиента".

-- Таблица позиций заказа
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price_cents INT NOT NULL,
    CONSTRAINT fk_items_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- Аналогично: индекс на order_id создаётся автоматически вместе с FK.
