<?php
require_once 'includes/functions.php';

$product = get_product((int)input($_GET, 'id'));
if (!$product) {
    http_response_code(404);
    $pageTitle = 'Товар не найден';
    require 'includes/header.php';
    echo '<h2>Товар не найден</h2><p><a href="catalog.php">Вернуться в каталог</a></p>';
    require 'includes/footer.php';
    exit;
}

$pageTitle = $product['name'];
$pageDescription = $product['name'] . ': ' . $product['description'];
require 'includes/header.php';
?>
<div class="product-detail">
    <img class="product-img large" src="images/<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>">

    <div>
        <p class="category"><?= e($product['category']) ?></p>
        <h2><?= e($product['name']) ?></h2>
        <p><?= e($product['description']) ?></p>
        <p class="price"><?= format_price($product['price']) ?></p>

        <form class="buy-form" method="post" action="add_to_cart.php">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $product['id'] ?>">

            <div class="field">
                <label for="size">Размер</label>
                <select name="size" id="size" required>
                    <?php foreach ($product['sizes'] as $size): ?>
                        <option value="<?= e($size) ?>"><?= e($size) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label for="qty">Количество</label>
                <input type="number" name="qty" id="qty" value="1" min="1" max="10" required>
            </div>

            <button type="submit">В корзину</button>
        </form>

        <p><a href="catalog.php">← Назад в каталог</a></p>
    </div>
</div>
<?php require 'includes/footer.php'; ?>
