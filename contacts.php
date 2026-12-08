<?php
require_once 'includes/functions.php';

$errors = [];
$name = $email = $message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $name    = input($_POST, 'name');
    $email   = input($_POST, 'email');
    $message = input($_POST, 'message');

    if (mb_strlen($name) < 2 || mb_strlen($name) > 50) {
        $errors[] = 'Имя должно содержать от 2 до 50 символов.';
    }
    if (mb_strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный e-mail.';
    }
    if (mb_strlen($message) < 10 || mb_strlen($message) > 1000) {
        $errors[] = 'Сообщение должно содержать от 10 до 1000 символов.';
    }
    if (!$errors) {
        query('INSERT INTO messages (name, email, message, created_at) VALUES (?, ?, ?, ?)',
              [$name, $email, $message, date('Y-m-d H:i:s')]);
        redirect('contacts.php?sent=1');
    }
}

$pageTitle = 'Контакты';
require 'includes/header.php';
?>
<h2>Контакты</h2>
<p>Есть вопрос о товаре, размере или заказе? Напишите нам.</p>

<?php if (isset($_GET['sent'])): ?>
    <div class="alert alert-success">Спасибо! Сообщение отправлено.</div>
<?php endif; ?>
<?php if ($errors): ?>
    <div class="alert alert-error"><ul>
        <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>

<form class="form-card" method="post" action="contacts.php">
    <?= csrf_field() ?>
    <div class="field">
        <label for="name">Имя</label>
        <input type="text" name="name" id="name" value="<?= e($name) ?>" maxlength="50" required>
    </div>
    <div class="field">
        <label for="email">E-mail</label>
        <input type="email" name="email" id="email" value="<?= e($email) ?>" maxlength="100" required>
    </div>
    <div class="field">
        <label for="message">Сообщение</label>
        <textarea name="message" id="message" rows="5" maxlength="1000" required><?= e($message) ?></textarea>
    </div>
    <button type="submit">Отправить</button>
</form>
<?php require 'includes/footer.php'; ?>
