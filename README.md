# Wear Shop — интернет-магазин одежды

Технологии: HTML, CSS, PHP (PDO), MySQL.

## Вход в админ-панель
Адрес: admin.php (ссылка внизу сайта). Логин: admin. Пароль: Wear-fOG36ytgVg

## Запуск на компьютере (XAMPP)
1. Скопируйте папку wear-shop в C:\xampp\htdocs\.
2. Запустите Apache и MySQL.
3. В http://localhost/phpmyadmin создайте базу wear_shop (utf8mb4_unicode_ci) и импортируйте database.sql.
4. Откройте http://localhost/wear-shop/.

## Публикация на бесплатном хостинге (на примере InfinityFree)
1. Зарегистрируйтесь и создайте сайт.
2. В панели управления откройте MySQL Databases и создайте базу.
3. Откройте phpMyAdmin этой базы и импортируйте database.sql.
4. В includes/config.php укажите хост (не localhost), имя базы, пользователя и пароль из панели.
5. Загрузите в папку htdocs все файлы, кроме README.md и database.sql.
6. Проверьте: каталог, заказ, форму контактов, вход в админку, добавление товара с фото.

## Страницы
- index.php — главная, новинки
- catalog.php — каталог: поиск, фильтр, сортировка
- product.php — товар, выбор размера
- cart.php, checkout.php — корзина и оформление заказа
- orders.php — заказы посетителя (по cookie)
- contacts.php — форма обратной связи
- admin.php, admin_product.php, admin_login.php — заказы, статусы, товары, сообщения

## База данных
- categories 1—N products 1—N product_sizes
- orders 1—N order_items (N—1 products)
- messages — обращения с сайта
- admins — администраторы (хранится только хеш пароля)

## Защита и проверка данных
- подготовленные запросы PDO (SQL-инъекции)
- htmlspecialchars при выводе (XSS)
- CSRF-токены во всех POST-формах
- password_hash / password_verify
- проверка всех полей на сервере, проверка типа и размера фото
