<?php
require_once 'includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $action = input($_POST, 'action');
    $id = (int)input($_POST, 'id');

    if ($action === 'status' && in_array(input($_POST, 'status'), ORDER_STATUSES, true)) {
        query('UPDATE orders SET status = ? WHERE id = ?', [input($_POST, 'status'), $id]);
    } elseif ($action === 'delete_product') {
        query('DELETE FROM products WHERE id = ?', [$id]); // в старых заказах название сохраняется
    } elseif ($action === 'logout') {
        unset($_SESSION['admin_id']);
        redirect('index.php');
    }
    redirect('admin.php');
}

$orders   = query('SELECT * FROM orders ORDER BY id DESC')->fetchAll();
$products = get_products();
$messages = query('SELECT * FROM messages ORDER BY id DESC')->fetchAll();

$pageTitle = 'Админ-панель';
require 'includes/header.php';
?>
<h2>Админ-панель</h2>
<div class="admin-bar">
    <a class="btn" href="admin_product.php">+ Добавить товар</a>
    <form method="post" action="admin.php">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="logout">
        <button class="btn-outline" type="submit">Выйти</button>
    </form>
</div>

<section class="admin-section">
    <h3>Заказы (<?= count($orders) ?>)</h3>
    <?php foreach ($orders as $order): ?>
        <div class="order-card">
            <p><strong>№<?= (int)$order['id'] ?></strong> от <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?> —
               <?= e($order['name']) ?>, <?= e($order['phone']) ?>, <?= e($order['address']) ?></p>
            <ul>
                <?php foreach (order_items($order['id']) as $item): ?>
                    <li><?= e($item['product_name']) ?> (<?= e($item['size']) ?>) × <?= (int)$item['qty'] ?></li>
                <?php endforeach; ?>
            </ul>
            <p class="price"><?= format_price($order['total']) ?></p>
            <form class="inline-form" method="post" action="admin.php">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="status">
                <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
                <select name="status" aria-label="Статус заказа">
                    <?php foreach (ORDER_STATUSES as $status): ?>
                        <option <?= $status === $order['status'] ? 'selected' : '' ?>><?= e($status) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn-small" type="submit">Сохранить статус</button>
            </form>
        </div>
    <?php endforeach; ?>
</section>

<section class="admin-section">
    <h3>Товары (<?= count($products) ?>)</h3>
    <div class="table-wrap">
        <table class="cart-table">
            <thead><tr><th>Фото</th><th>Название</th><th>Цена</th><th>Размеры</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><img class="thumb" src="images/<?= e($p['image']) ?>" alt=""></td>
                    <td><?= e($p['name']) ?></td>
                    <td><?= format_price($p['price']) ?></td>
                    <td><?= e(implode(', ', $p['sizes'])) ?></td>
                    <td>
                        <div class="inline-form">
                            <a href="admin_product.php?id=<?= $p['id'] ?>">Изменить</a>
                            <form method="post" action="admin.php" onsubmit="return confirm('Удалить товар?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete_product">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <button class="btn-small btn-danger" type="submit">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="admin-section">
    <h3>Сообщения (<?= count($messages) ?>)</h3>
    <?php foreach ($messages as $m): ?>
        <div class="order-card">
            <p><strong><?= e($m['name']) ?></strong> (<?= e($m['email']) ?>), <?= date('d.m.Y H:i', strtotime($m['created_at'])) ?></p>
            <p><?= nl2br(e($m['message'])) ?></p>
        </div>
    <?php endforeach; ?>
</section>
<?php require 'includes/footer.php'; ?>
