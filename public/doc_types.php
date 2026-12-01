<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/DocType.php';
require_once __DIR__ . '/../includes/check_access.php';
requireAdmin();

$db = (new Database())->connect();
$model = new DocType($db);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $model->create($_POST['type_name'] ?? '', $_POST['category_code'] ?? '', (int)($_POST['norm_days'] ?? 3), $_POST['description'] ?? '');
    header('Location: doc_types.php');
    exit;
}
if (isset($_GET['delete'])) {
    try {
        $model->delete((int)$_GET['delete']);
        header('Location: doc_types.php');
        exit;
    } catch (PDOException $ex) {
        $error = 'Нельзя удалить тип документа, используемый в реестре.';
    }
}

$types = $model->readAll();
$pageTitle = 'Типы документов';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1>Справочник типов документов</h1></div>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<div class="card">
    <h3 style="margin-bottom: 12px;">Добавить новый тип документа</h3>
    <form method="POST" class="form-grid">
        <div class="form-group"><label>Наименование</label><input type="text" name="type_name" required></div>
        <div class="form-group"><label>Код категории</label><input type="text" name="category_code" required placeholder="OSAGO"></div>
        <div class="form-group"><label>Регламентный срок (дней)</label><input type="number" name="norm_days" value="5" min="1" required></div>
        <div class="form-group"><label>Описание</label><input type="text" name="description"></div>
        <div class="form-group" style="display:flex; align-items:end;"><button type="submit" class="btn btn-primary">Добавить тип</button></div>
    </form>
</div>

<div class="card table-wrap">
    <table>
        <thead><tr><th>ID</th><th>Наименование</th><th>Код</th><th>Срок (дн.)</th><th>Описание</th><th>Действия</th></tr></thead>
        <tbody>
        <?php foreach ($types as $t): ?>
            <tr>
                <td><?= (int)$t['id_type'] ?></td>
                <td><strong><?= e($t['type_name']) ?></strong></td>
                <td><?= e($t['category_code']) ?></td>
                <td><?= (int)$t['norm_days'] ?></td>
                <td><?= e($t['description']) ?></td>
                <td><a href="doc_types.php?delete=<?= (int)$t['id_type'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить тип документа?')">Удалить</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>