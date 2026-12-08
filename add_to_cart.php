<?php
// Обработчик добавления в корзину: ничего не выводит, только перенаправляет.
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    cart_add(
        (int)input($_POST, 'id'),
        input($_POST, 'size'),
        (int)input($_POST, 'qty')
    );
}
header('Location: cart.php');
exit;
