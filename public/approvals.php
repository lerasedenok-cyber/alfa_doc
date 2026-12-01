<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Approval.php';
require_once __DIR__ . '/../includes/check_access.php';
requireAuth();

$db = (new Database())->connect();
$model = new Approval($db);
$message = '';

if (isset($_GET['delete']) && isAdmin()) {
    $model->delete((int)$_GET['delete']);
    $message = 'Запись согласования удалена.';
}

$docFilter = isset($_GET['doc_id']) ? (int)$_GET['doc_id'] : null;
$items = $model->readAll($docFilter);

$pageTitle = 'Журнал согласований';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1>Журнал согласований документов</h1>
    <div>
        <?php if ($docFilter): ?><a href="approvals.php" class="btn btn-secondary">Показать все</a><?php endif; ?>
        <a href="approval_add.php<?= $docFilter ? '?doc_id=' . $docFilter : '' ?>" class="btn btn-primary">+ Добавить этап</a>
    </div>
</div>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>

<div class="card table-wrap">
    <table>
        <thead>
            <tr><th>ID</th><th>Документ</th><th>Контрагент</th><th>Этап проверки</th><th>Дата</th><th>Решение</th><th>Комментарий</th><?php if (isAdmin()): ?><th>Действия</th><?php endif; ?></tr>
        </thead>
        <tbody>
        <?php foreach ($items as $row): ?>
            <?php
            $badge = $row['decision'] === 'Согласовано' ? 'badge-ok' : ($row['decision'] === 'Отклонено' ? 'badge-bad' : 'badge-warn');
            ?>
            <tr>
                <td><?= (int)$row['id_approval'] ?></td>
                <td><strong><?= e($row['reg_number']) ?></strong><br><small><?= e($row['doc_title']) ?></small></td>
                <td><?= e($row['counterparty_name']) ?></td>
                <td><?= e($row['stage_name']) ?></td>
                <td><?= e($row['review_date']) ?></td>
                <td><span class="badge <?= $badge ?>"><?= e($row['decision']) ?></span></td>
                <td><?= e($row['comment']) ?></td>
                <?php if (isAdmin()): ?>
                    <td><a href="approvals.php?delete=<?= (int)$row['id_approval'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить запись?')">Удалить</a></td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>