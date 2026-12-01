<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../includes/check_access.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = (new Database())->connect();
    $userModel = new User($db);
    $user = $userModel->login($_POST['login'] ?? '', $_POST['password'] ?? '');

    if ($user) {
        $_SESSION['user_id'] = (int)$user['id_user'];
        $_SESSION['user_login'] = $user['login'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_department'] = $user['department'];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Неверный логин или пароль.';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход — СЭД АО «АльфаСтрахование»</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="brand" style="margin-bottom: 20px;">
            <span class="brand-badge">АС</span>
            <div>
                <div class="brand-title">АО «АльфаСтрахование»</div>
                <div class="brand-sub">Авторизация в системе документооборота</div>
            </div>
        </div>
        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Логин</label>
                <input type="text" name="login" required placeholder="Например: admin_kuznetsov">
            </div>
            <div class="form-group">
                <label>Пароль</label>
                <input type="password" name="password" required placeholder="Введите пароль">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Войти в систему</button>
        </form>
        <p style="margin-top: 14px; font-size: 12px; color: #6b7280;">
            Тестовый вход: <b>admin_kuznetsov</b> (Администратор) или <b>sokolov_av</b> (Сотрудник), пароль: <b>password</b>
        </p>
    </div>
</div>
</body>
</html>