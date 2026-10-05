-- Тестовые данные: 10 клиентов, 15 заказов (2 клиента намеренно без заказов
-- — чтобы проверить запрос "клиенты без заказов").
-- Запускать на пустых таблицах (после schema.sql), чтобы id совпадали.

USE bizflow;

INSERT INTO customers (name, email) VALUES
('Иван Иванов', 'ivan@example.com'),
('Петр Петров', 'petr@example.com'),
('Анна Сидорова', 'anna@example.com'),
('Мария Кузнецова', 'maria@example.com'),
('Сергей Смирнов', 'sergey@example.com'),
('Ольга Попова', 'olga@example.com'),
('Дмитрий Соколов', 'dmitry@example.com'),
('Наталья Лебедева', 'natalia@example.com'),
('Алексей Козлов', 'alexey@example.com'),
('Екатерина Новикова', 'ekaterina@example.com');
-- id 9 (Алексей) и id 10 (Екатерина) ниже намеренно не получают заказов.

INSERT INTO orders (customer_id, status, total_cents) VALUES
(1, 'completed', 10000),
(1, 'completed', 25000),
(2, 'completed', 5000),
(2, 'new',       7500),
(3, 'completed', 12000),
(3, 'completed', 30000),
(3, 'cancelled', 8000),
(4, 'completed', 4500),
(5, 'completed', 22000),
(5, 'new',       3000),
(6, 'completed', 9000),
(6, 'completed', 15000),
(7, 'completed', 6000),
(7, 'completed', 18000),
(8, 'completed', 11000);

INSERT INTO order_items (order_id, title, quantity, price_cents) VALUES
(1,  'Клавиатура Logitech',      1, 10000),
(2,  'Монитор Dell 24"',         1, 25000),
(3,  'Мышь беспроводная',        1, 5000),
(4,  'Веб-камера HD',            1, 7500),
(5,  'SSD-накопитель 512GB',     1, 12000),
(6,  'Ноутбук — сумка',          1, 30000),
(7,  'Наушники накладные',       1, 8000),
(8,  'USB-хаб',                  1, 4500),
(9,  'Планшет для рисования',    1, 22000),
(10, 'Флешка 128GB',             1, 3000),
(11, 'Коврик для мыши XL',       1, 9000),
(12, 'Микрофон конденсаторный',  1, 15000),
(13, 'Кабель HDMI 2м',           1, 6000),
(14, 'Внешний аккумулятор',      1, 18000),
(15, 'Стойка для ноутбука',      1, 11000);
