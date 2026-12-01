<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Document.php';
require_once __DIR__ . '/../classes/Counterparty.php';
require_once __DIR__ . '/../classes/DocType.php';
require_once __DIR__ . '/../includes/check_access.php';
requireAuth();

$db = (new Database())->connect();
$docModel = new Document($db);
$id = (int)($_GET['id'] ?? 0);
$doc = $docModel->readOne($id);
if (!$doc) {
    header('Location: documents.php');
    exit;
}

$counterparties = (new Counterparty($db))->readAll();
$docTypes = (new DocType($db))->readAll();
$statuses = ['Черновик', 'На проверке', 'На доработке', 'Согласован', 'Отклонён', 'В архиве'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $filePath = $doc['file_path'];
    if (!empty($_FILES['doc_file']['name']) && $_FILES['doc_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../uploads/docs/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['doc_file']['name']));
        if (move_uploaded_file($_FILES['doc_file']['tmp_name'], $uploadDir . $safeName)) {
            $filePath = 'uploads/docs/' . $safeName;
        }
    }

    $docModel->update(
        $id,
        $_POST['reg_number'] ?? '',
        $_POST['title'] ?? '',
        $_POST['created_date'] ?? $doc['created_date'],
        $_POST['status'] ?? $doc['status'],
        $filePath,
        (int)$_POST['id_counterparty'],
        (int)$_POST['id_type']
    );
    header('Location: documents.php');
    exit;
}

$pageTitle = 'Редактирование документа';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1>Редактирование документа <?= e($doc['reg_number']) ?></h1>
    <a href="documents.php" class="btn btn-secondary">Назад к реестру</a>
</div>
<div class="card">
    <form method="POST" enctype="multipart/form-data">
        <div class="form-grid">
            <div class="form-group"><label>Регистрационный номер</label><input type="text" name="reg_number" value="<?= e($doc['reg_number']) ?>" required></div>
            <div class="form-group"><label>Дата создания</label><input type="date" name="created_date" value="<?= e($doc['created_date']) ?>" required></div>
            <div class="form-group">
                <label>Контрагент</label>
                <select name="id_counterparty">
                    <?php foreach ($counterparties as $c): ?>
                        <option value="<?= (int)$c['id_counterparty'] ?>" <?= (int)$c['id_counterparty'] === (int)$doc['id_counterparty'] ? 'selected' : '' ?>><?= e($c['full_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Тип документа</label>
                <select name="id_type">
                    <?php foreach ($docTypes as $t): ?>
                        <option value="<?= (int)$t['id_type'] ?>" <?= (int)$t['id_type'] === (int)$doc['id_type'] ? 'selected' : '' ?>><?= e($t['type_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Статус</label>
                <select name="status">
                    <?php foreach ($statuses as $st): ?>
                        <option value="<?= e($st) ?>" <?= $st === $doc['status'] ? 'selected' : '' ?>><?= e($st) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label>Заменить файл (текущий: <?= e($doc['file_path'] ?: 'нет') ?>)</label><input type="file" name="doc_file"></div>
        </div>
        <div class="form-group"><label>Заголовок документа</label><input type="text" name="title" value="<?= e($doc['title']) ?>" required></div>
        <button type="submit" class="btn btn-primary">Сохранить изменения</button>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>