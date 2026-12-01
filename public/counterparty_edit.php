<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Counterparty.php';
require_once __DIR__ . '/../includes/check_access.php';
requireAuth();

$db = (new Database())->connect();
$model = new Counterparty($db);
$id = (int)($_GET['id'] ?? 0);
$item = $model->readOne($id);
if (!$item) {
    header('Location: counterparties.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $model->update(
        $id,
        $_POST['full_name'] ?? '',
        $_POST['phone'] ?? '',
        $_POST['email'] ?? '',
        $_POST['address'] ?? '',
        $_POST['registration_date'] ?? $item['registration_date']
    );
    header('Location: counterparties.php');
    exit;
}

$pageTitle = 'Редактировать контрагента';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1>Редактирование контрагента #<?= $id ?></h1>
    <a href="counterparties.php" class="btn btn-secondary">Назад к списку</a>
</div>
<div class="card">
    <form method="POST">
        <div class="form-grid">
            <div class="form-group"><label>ФИО / Наименование организации</label><input type="text" name="full_name" value="<?= e($item['full_name']) ?>" required></div>
            <div class="form-group"><label>Телефон</label><input type="text" name="phone" value="<?= e($item['phone']) ?>" required></div>
            <div class="form-group"><label>Электронная почта</label><input type="email" name="email" value="<?= e($item['email']) ?>" required></div>
            <div class="form-group"><label>Дата регистрации</label><input type="date" name="registration_date" value="<?= e($item['registration_date']) ?>" required></div>
        </div>
        <div class="form-group"><label>Адрес</label><input type="text" name="address" value="<?= e($item['address']) ?>" required></div>
        <button type="submit" class="btn btn-primary">Обновить данные</button>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>