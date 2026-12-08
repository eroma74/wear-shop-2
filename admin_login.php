<?php
require_once 'includes/functions.php';

$error = '';
$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $login = input($_POST, 'login');
    $admin = query('SELECT id, password_hash FROM admins WHERE login = ?', [$login])->fetch();

    if ($admin && password_verify(input($_POST, 'password'), $admin['password_hash'])) {
        session_regenerate_id(true); // защита от подмены сессии
        $_SESSION['admin_id'] = (int)$admin['id'];
        redirect('admin.php');
    }
    sleep(1); // замедляет подбор пароля
    $error = 'Неверный логин или пароль.';
}

$pageTitle = 'Вход для администратора';
require 'includes/header.php';
?>
<h2>Вход для администратора</h2>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
<form class="form-card" method="post" action="admin_login.php">
    <?= csrf_field() ?>
    <div class="field">
        <label for="login">Логин</label>
        <input type="text" name="login" id="login" value="<?= e($login) ?>" required>
    </div>
    <div class="field">
        <label for="password">Пароль</label>
        <input type="password" name="password" id="password" required>
    </div>
    <button type="submit">Войти</button>
</form>
<?php require 'includes/footer.php'; ?>
