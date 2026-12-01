<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Counterparty.php';
require_once __DIR__ . '/../includes/check_access.php';
requireAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = (new Database())->connect();
    (new Counterparty($db))->create(
        $_POST['full_name'] ?? '',
        $_POST['phone'] ?? '',
        $_POST['email'] ?? '',
        $_POST['address'] ?? '',
        $_POST['registration_date'] ?? date('Y-m-d')
    );
    header('Location: counterparties.php');
    exit;
}

$pageTitle = 'Добавить контрагента';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1>Добавление нового контрагента</h1>
    <a href="counterparties.php" class="btn btn-secondary">Назад к списку</a>
</div>
<div class="card">
    <form method="POST">
        <div class="form-grid">
            <div class="form-group"><label>ФИО / Наименование организации</label><input type="text" name="full_name" required></div>
            <div class="form-group"><label>Телефон</label><input type="text" name="phone" required></div>
            <div class="form-group"><label>Электронная почта</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Дата регистрации</label><input type="date" name="registration_date" value="<?= date('Y-m-d') ?>" required></div>
        </div>
        <div class="form-group"><label>Адрес</label><input type="text" name="address" required></div>
        <button type="submit" class="btn btn-primary">Сохранить контрагента</button>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>