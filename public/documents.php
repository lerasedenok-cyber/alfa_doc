<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Document.php';
require_once __DIR__ . '/../includes/check_access.php';
requireAuth();

$db = (new Database())->connect();
$docModel = new Document($db);
$message = '';
$error = '';

if (isset($_GET['delete'])) {
    if (!isAdmin()) {
        $error = 'Удаление документов доступно только администратору.';
    } else {
        $docModel->delete((int)$_GET['delete']);
        $message = 'Документ и история его согласований удалены.';
    }
}

$search = trim($_GET['q'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');
$docs = $docModel->readAll($search, $statusFilter);
$statuses = ['Черновик', 'На проверке', 'На доработке', 'Согласован', 'Отклонён', 'В архиве'];

$pageTitle = 'Реестр документов';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1>Реестр документов</h1>
    <a href="document_add.php" class="btn btn-primary">+ Зарегистрировать документ</a>
</div>
<?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<div class="card">
    <form method="GET" class="filter-bar">
        <input type="text" name="q" value="<?= e($search) ?>" placeholder="Поиск по номеру, названию или контрагенту..." style="min-width: 280px;">
        <select name="status">
            <option value="">Все статусы</option>
            <?php foreach ($statuses as $st): ?>
                <option value="<?= e($st) ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= e($st) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-secondary">Найти</button>
        <a href="documents.php" class="btn btn-secondary">Сбросить</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Рег. №</th><th>Заголовок</th><th>Тип</th><th>Контрагент</th><th>Ответственный</th><th>Дата</th><th>Статус</th><th>Действия</th></tr>
            </thead>
            <tbody>
            <?php foreach ($docs as $d): ?>
                <?php
                $badge = 'badge-info';
                if (in_array($d['status'], ['Согласован', 'В архиве'], true)) $badge = 'badge-ok';
                elseif (in_array($d['status'], ['На проверке', 'На доработке'], true)) $badge = 'badge-warn';
                elseif ($d['status'] === 'Отклонён') $badge = 'badge-bad';
                ?>
                <tr>
                    <td><strong><?= e($d['reg_number']) ?></strong></td>
                    <td>
                        <?= e($d['title']) ?>
                        <?php if (!empty($d['file_path']) && file_exists(__DIR__ . '/../' . $d['file_path'])): ?>
                            <br><a href="../<?= e($d['file_path']) ?>" target="_blank" style="font-size: 12px; color: #ef3124;">Открыть файл</a>
                        <?php endif; ?>
                    </td>
                    <td><?= e($d['type_name']) ?></td>
                    <td><?= e($d['counterparty_name']) ?></td>
                    <td><?= e($d['author_name']) ?></td>
                    <td><?= e($d['created_date']) ?></td>
                    <td><span class="badge <?= $badge ?>"><?= e($d['status']) ?></span></td>
                    <td style="white-space: nowrap;">
                        <a href="document_edit.php?id=<?= (int)$d['id_document'] ?>" class="btn btn-secondary btn-sm">Изменить</a>
                        <a href="approvals.php?doc_id=<?= (int)$d['id_document'] ?>" class="btn btn-secondary btn-sm">Согласования</a>
                        <?php if (isAdmin()): ?>
                            <a href="documents.php?delete=<?= (int)$d['id_document'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить документ и историю его согласования?')">Удалить</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>