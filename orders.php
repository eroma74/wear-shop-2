<?php
$pageTitle = 'Мои заказы';
require 'includes/header.php';
$orders = query('SELECT * FROM orders WHERE client_token = ? ORDER BY id DESC', [CLIENT_TOKEN])->fetchAll();
?>
<h2>Мои заказы</h2>

<?php if (isset($_GET['new'])): ?>
    <div class="alert alert-success">Спасибо! Ваш заказ оформлен.</div>
<?php endif; ?>

<?php if (empty($orders)): ?>
    <p>У вас пока нет заказов.</p>
    <a class="btn" href="catalog.php">Перейти в каталог</a>
<?php else: ?>
    <?php foreach ($orders as $order): ?>
        <section class="order-card">
            <h3>Заказ №<?= $order['id'] ?> от <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></h3>
            <p><span class="status"><?= e($order['status']) ?></span></p>
            <p>Получатель: <?= e($order['name']) ?>, <?= e($order['phone']) ?><br>
               Адрес: <?= e($order['address']) ?></p>
            <ul>
                <?php foreach (order_items($order['id']) as $item): ?>
                    <li>
                        <?= e($item['product_name']) ?> (размер <?= e($item['size']) ?>)
                        × <?= $item['qty'] ?> = <?= format_price($item['price'] * $item['qty']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p class="price">Итого: <?= format_price($order['total']) ?></p>
        </section>
    <?php endforeach; ?>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
