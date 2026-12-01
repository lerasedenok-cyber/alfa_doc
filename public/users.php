<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../includes/check_access.php';
requireAdmin();

$db = (new Database())->connect();
$model = new User($db);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $model->create($_POST['login'] ?? '', $_POST['password'] ?? 'password', $_POST['role'] ?? 'Сотрудник', $_POST['full_name'] ?? '', $_POST['department'] ?? '');
        header('Location: users.php');
        exit;
    } catch (PDOException $ex) {
        $error = 'Пользователь с таким логином уже существует.';
    }
}
if (isset($_GET['delete'])) {
    if ((int)$_GET['delete'] === (int)$_SESSION['user_id']) {
        $error = 'Нельзя удалить собственную учётную запись.';
    } else {
        try {
            $model->delete((int)$_GET['delete']);
            header('Location: users.php');
            exit;
        } catch (PDOException $ex) {
            $error = 'Нельзя удалить пользователя, за которым закреплены документы.';
        }
    }
}

$users = $model->readAll();
$pageTitle = 'Пользователи системы';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1>Управление пользователями</h1></div>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<div class="card">
    <h3 style="margin-bottom: 12px;">Создать учётную запись</h3>
    <form method="POST" class="form-grid">
        <div class="form-group"><label>ФИО</label><input type="text" name="full_name" required></div>
        <div class="form-group"><label>Подразделение</label><input type="text" name="department" required></div>
        <div class="form-group"><label>Логин</label><input type="text" name="login" required></div>
        <div class="form-group"><label>Пароль</label><input type="password" name="password" required></div>
        <div class="form-group">
            <label>Роль</label>
            <select name="role">
                <option value="Сотрудник">Сотрудник</option>
                <option value="Администратор">Администратор</option>
            </select>
        </div>
        <div class="form-group" style="display:flex; align-items:end;"><button type="submit" class="btn btn-primary">Добавить пользователя</button></div>
    </form>
</div>

<div class="card table-wrap">
    <table>
        <thead><tr><th>ID</th><th>ФИО</th><th>Логин</th><th>Роль</th><th>Подразделение</th><th>Действия</th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int)$u['id_user'] ?></td>
                <td><strong><?= e($u['full_name']) ?></strong></td>
                <td><?= e($u['login']) ?></td>
                <td><span class="badge <?= $u['role'] === 'Администратор' ? 'badge-bad' : 'badge-ok' ?>"><?= e($u['role']) ?></span></td>
                <td><?= e($u['department']) ?></td>
                <td><a href="users.php?delete=<?= (int)$u['id_user'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить пользователя?')">Удалить</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>