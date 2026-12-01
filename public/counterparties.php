<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Counterparty.php';
require_once __DIR__ . '/../includes/check_access.php';
requireAuth();

$db = (new Database())->connect();
$model = new Counterparty($db);
$message = '';
$error = '';

if (isset($_GET['delete'])) {
    if (!isAdmin()) {
        $error = 'Удаление контрагентов доступно только администратору.';
    } else {
        try {
            $model->delete((int)$_GET['delete']);
            $message = 'Запись контрагента удалена.';
        } catch (PDOException $ex) {
            $error = 'Нельзя удалить контрагента, так как к нему привязаны документы.';
        }
    }
}

$items = $model->readAll();
$pageTitle = 'Контрагенты';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1>Справочник контрагентов</h1>
    <a href="counterparty_add.php" class="btn btn-primary">+ Добавить контрагента</a>
</div>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<div class="card table-wrap">
    <table>
        <thead>
            <tr><th>ID</th><th>ФИО / Наименование</th><th>Телефон</th><th>E-mail</th><th>Адрес</th><th>Регистрация</th><th>Действия</th></tr>
        </thead>
        <tbody>
        <?php foreach ($items as $row): ?>
            <tr>
                <td><?= (int)$row['id_counterparty'] ?></td>
                <td><strong><?= e($row['full_name']) ?></strong></td>
                <td><?= e($row['phone']) ?></td>
                <td><?= e($row['email']) ?></td>
                <td><?= e($row['address']) ?></td>
                <td><?= e($row['registration_date']) ?></td>
                <td style="white-space: nowrap;">
                    <a href="counterparty_edit.php?id=<?= (int)$row['id_counterparty'] ?>" class="btn btn-secondary btn-sm">Изменить</a>
                    <?php if (isAdmin()): ?>
                        <a href="counterparties.php?delete=<?= (int)$row['id_counterparty'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить контрагента?')">Удалить</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>