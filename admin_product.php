<?php
require_once 'includes/functions.php';
require_admin();

$id = (int)input($_GET, 'id');
$product = $id ? get_product($id) : null;
if ($id && !$product) {
    redirect('admin.php');
}
$categories = query('SELECT id, name FROM categories ORDER BY id')->fetchAll();

$errors = [];
$name        = $product['name'] ?? '';
$categoryId  = (int)($product['category_id'] ?? 0);
$price       = $product['price'] ?? '';
$description = $product['description'] ?? '';
$sizes       = implode(', ', $product['sizes'] ?? []);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $name        = input($_POST, 'name');
    $categoryId  = (int)input($_POST, 'category_id');
    $price       = input($_POST, 'price');
    $description = input($_POST, 'description');
    $sizes       = input($_POST, 'sizes');
    $sizeList    = array_unique(array_filter(array_map('trim', explode(',', $sizes)), 'strlen'));

    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $errors[] = 'Название: от 2 до 100 символов.';
    if (!in_array($categoryId, array_map('intval', array_column($categories, 'id')), true)) $errors[] = 'Выберите категорию.';
    if (!ctype_digit($price) || $price < 1 || $price > 10000000) $errors[] = 'Цена: целое число от 1 до 10 000 000.';
    if (mb_strlen($description) < 5 || mb_strlen($description) > 500) $errors[] = 'Описание: от 5 до 500 символов.';
    if (!$sizeList) $errors[] = 'Укажите хотя бы один размер.';
    foreach ($sizeList as $size) {
        if (!preg_match('/^[A-Za-z0-9]{1,5}$/', $size)) {
            $errors[] = 'Размеры: латинские буквы и цифры, через запятую.';
            break;
        }
    }

    // Проверка загруженного фото: тип определяется по содержимому, а не по имени файла
    $image = $product['image'] ?? '';
    $file = $_FILES['image'] ?? null;
    $hasFile = $file && $file['error'] !== UPLOAD_ERR_NO_FILE;
    $extension = null;
    if ($hasFile) {
        $info = $file['error'] === UPLOAD_ERR_OK ? @getimagesize($file['tmp_name']) : false;
        $extension = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$info[2] ?? 0] ?? null;
        if (!$extension || $file['size'] > 2 * 1024 * 1024) $errors[] = 'Фото: JPG, PNG или WebP не больше 2 МБ.';
    } elseif (!$product) {
        $errors[] = 'Добавьте фото товара.';
    }

    if (!$errors && $hasFile) {
        $image = bin2hex(random_bytes(8)) . '.' . $extension;
        if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/images/' . $image)) {
            $errors[] = 'Не удалось сохранить фото.';
        }
    }

    if (!$errors) {
        $values = [$categoryId, $name, (int)$price, $description, $image];
        db()->beginTransaction();
        if ($product) {
            query('UPDATE products SET category_id = ?, name = ?, price = ?, description = ?, image = ? WHERE id = ?',
                  array_merge($values, [$id]));
            query('DELETE FROM product_sizes WHERE product_id = ?', [$id]);
        } else {
            query('INSERT INTO products (category_id, name, price, description, image) VALUES (?, ?, ?, ?, ?)', $values);
            $id = db()->lastInsertId();
        }
        foreach ($sizeList as $size) {
            query('INSERT INTO product_sizes (product_id, size) VALUES (?, ?)', [$id, $size]);
        }
        db()->commit();
        redirect('admin.php');
    }
}

$pageTitle = $product ? 'Изменить товар' : 'Новый товар';
require 'includes/header.php';
?>
<h2><?= e($pageTitle) ?></h2>
<?php if ($errors): ?>
    <div class="alert alert-error"><ul>
        <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>

<form class="form-card" method="post" enctype="multipart/form-data"
      action="admin_product.php<?= $product ? '?id=' . $product['id'] : '' ?>">
    <?= csrf_field() ?>
    <div class="field">
        <label for="name">Название</label>
        <input type="text" name="name" id="name" value="<?= e($name) ?>" maxlength="100" required>
    </div>
    <div class="field">
        <label for="category_id">Категория</label>
        <select name="category_id" id="category_id" required>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= (int)$c['id'] === $categoryId ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field">
        <label for="price">Цена, ₸</label>
        <input type="number" name="price" id="price" value="<?= e($price) ?>" min="1" required>
    </div>
    <div class="field">
        <label for="description">Описание</label>
        <textarea name="description" id="description" rows="3" maxlength="500" required><?= e($description) ?></textarea>
    </div>
    <div class="field">
        <label for="sizes">Размеры через запятую</label>
        <input type="text" name="sizes" id="sizes" value="<?= e($sizes) ?>" placeholder="S, M, L" required>
    </div>
    <div class="field">
        <label for="image">Фото<?= $product ? ' (если нужно заменить)' : '' ?></label>
        <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp">
    </div>
    <button type="submit">Сохранить</button>
</form>
<p style="margin-top:1.5rem"><a href="admin.php">← Назад в админ-панель</a></p>
<?php require 'includes/footer.php'; ?>
