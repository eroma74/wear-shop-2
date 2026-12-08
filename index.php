<?php
$pageTitle = 'Главная';
require 'includes/header.php';
$featured = array_slice(get_products(), 0, 3); // три самых новых товара;
?>
<section class="hero">
    <h2>Одежда на каждый день</h2>
    <p>Футболки, джинсы, худи и куртки: удобно, стильно и по честным ценам.</p>
    <?php if (page_enabled('catalog.php')): ?>
        <a class="btn" href="catalog.php">Смотреть каталог</a>
    <?php endif; ?>
</section>

<h2>Новинки</h2>
<div class="product-grid">
    <?php foreach ($featured as $p): ?>
        <?php include 'includes/product_card.php'; ?>
    <?php endforeach; ?>
</div>
<?php require 'includes/footer.php'; ?>
