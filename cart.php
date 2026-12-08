<?php
require_once 'includes/functions.php';

// Обработка действий в корзине
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $action = input($_POST, 'action');
    if ($action === 'update') {
        foreach ((array)($_POST['qty'] ?? []) as $key => $qty) {
            cart_update($key, (int)$qty);
        }
    } elseif ($action === 'remove') {
        cart_remove(input($_POST, 'key'));
    } elseif ($action === 'clear') {
        $_SESSION['cart'] = [];
    }
    header('Location: cart.php'); // защита от повторной отправки формы при обновлении страницы
    exit;
}

$pageTitle = 'Корзина';
require 'includes/header.php';
$items = cart_items();
?>
<h2>Корзина</h2>

<?php if (empty($items)): ?>
    <p>Корзина пуста.</p>
    <a class="btn" href="catalog.php">Перейти в каталог</a>
<?php else: ?>
    <form method="post" action="cart.php">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="update">
        <div class="table-wrap">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Товар</th><th>Размер</th><th>Цена</th><th>Кол-во</th><th>Сумма</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><a href="product.php?id=<?= $item['product']['id'] ?>"><?= e($item['product']['name']) ?></a></td>
                            <td><?= e($item['size']) ?></td>
                            <td><?= format_price($item['product']['price']) ?></td>
                            <td><input type="number" name="qty[<?= e($item['key']) ?>]" value="<?= $item['qty'] ?>" min="0" max="10" aria-label="Количество"></td>
                            <td><?= format_price($item['subtotal']) ?></td>
                            <td><button class="btn-small btn-danger" type="submit" form="remove-<?= e($item['key']) ?>">Удалить</button></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr class="total-row">
                        <td colspan="4">Итого</td>
                        <td colspan="2"><?= format_price(cart_total()) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <button class="btn-outline" type="submit">Пересчитать</button>
    </form>

    <?php foreach ($items as $item): ?>
        <form id="remove-<?= e($item['key']) ?>" method="post" action="cart.php">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="remove">
            <input type="hidden" name="key" value="<?= e($item['key']) ?>">
        </form>
    <?php endforeach; ?>

    <div class="cart-actions">
        <a class="btn" href="checkout.php">Оформить заказ</a>
        <form method="post" action="cart.php">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="clear">
            <button class="btn-danger" type="submit">Очистить корзину</button>
        </form>
    </div>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
