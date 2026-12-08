<?php
require_once 'includes/functions.php';

$categories = get_categories();

// Параметры из адресной строки: ?category=...&q=...&sort=...
$selected = input($_GET, 'category');
if (!in_array($selected, $categories, true)) {
    $selected = '';
}
$search = mb_substr(input($_GET, 'q'), 0, 50);
$sort   = input($_GET, 'sort') ?: 'new';
$products = get_products($selected, $search, $sort);

$pageTitle = 'Каталог';
require 'includes/header.php';
?>
<h2>Каталог</h2>

<form class="filter-form" method="get" action="catalog.php">
    <label for="q">Поиск:</label>
    <input type="search" name="q" id="q" value="<?= e($search) ?>" maxlength="50" placeholder="Название товара">
    <label for="category">Категория:</label>
    <select name="category" id="category">
        <option value="">Все</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat) ?>" <?= $cat === $selected ? 'selected' : '' ?>><?= e($cat) ?></option>
        <?php endforeach; ?>
    </select>
    <label for="sort">Сортировка:</label>
    <select name="sort" id="sort">
        <?php foreach (['new' => 'Сначала новые', 'cheap' => 'Сначала дешёвые', 'expensive' => 'Сначала дорогие'] as $value => $label): ?>
            <option value="<?= $value ?>" <?= $value === $sort ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Показать</button>
</form>

<?php if (empty($products)): ?>
    <p>Товары не найдены. <a href="catalog.php">Сбросить фильтры</a></p>
<?php else: ?>
    <div class="product-grid">
        <?php foreach ($products as $p): ?>
            <?php include 'includes/product_card.php'; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
