<?php
require_once 'includes/functions.php';

// Нельзя оформить пустую корзину
if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

$errors = [];
$name = $phone = $address = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $name    = input($_POST, 'name');
    $phone   = input($_POST, 'phone');
    $address = input($_POST, 'address');

    // Проверка данных на стороне сервера
    if (mb_strlen($name) < 2 || mb_strlen($name) > 50) {
        $errors[] = 'Имя должно содержать от 2 до 50 символов.';
    }
    if (!preg_match('/^\+?[0-9\s\-()]{10,18}$/', $phone)) {
        $errors[] = 'Введите корректный номер телефона.';
    }
    if (mb_strlen($address) < 5 || mb_strlen($address) > 255) {
        $errors[] = 'Укажите адрес доставки (от 5 до 255 символов).';
    }

    $items = cart_items();
    if (empty($errors) && $items) {
        create_order($name, $phone, $address, $items);
        $_SESSION['cart'] = [];
        redirect('orders.php?new=1');
    }
}

$pageTitle = 'Оформление заказа';
require 'includes/header.php';
?>
<h2>Оформление заказа</h2>
<p>Сумма к оплате: <span class="price"><?= format_price(cart_total()) ?></span></p>

<?php if ($errors): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form class="form-card" method="post" action="checkout.php">
    <?= csrf_field() ?>
    <div class="field">
        <label for="name">Имя</label>
        <input type="text" name="name" id="name" value="<?= e($name) ?>" required>
    </div>
    <div class="field">
        <label for="phone">Телефон</label>
        <input type="tel" name="phone" id="phone" value="<?= e($phone) ?>" placeholder="+7 777 123 45 67" required>
    </div>
    <div class="field">
        <label for="address">Адрес доставки</label>
        <textarea name="address" id="address" rows="3" required><?= e($address) ?></textarea>
    </div>
    <button type="submit">Подтвердить заказ</button>
</form>

<p style="margin-top:1.5rem"><a href="cart.php">← Вернуться в корзину</a></p>
<?php require 'includes/footer.php'; ?>
