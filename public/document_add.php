<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Document.php';
require_once __DIR__ . '/../classes/Counterparty.php';
require_once __DIR__ . '/../classes/DocType.php';
require_once __DIR__ . '/../includes/check_access.php';
requireAuth();

$db = (new Database())->connect();
$counterparties = (new Counterparty($db))->readAll();
$docTypes = (new DocType($db))->readAll();
$statuses = ['Черновик', 'На проверке', 'На доработке', 'Согласован', 'Отклонён', 'В архиве'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $filePath = null;
    if (!empty($_FILES['doc_file']['name']) && $_FILES['doc_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../uploads/docs/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($_FILES['doc_file']['name']));
        if (move_uploaded_file($_FILES['doc_file']['tmp_name'], $uploadDir . $safeName)) {
            $filePath = 'uploads/docs/' . $safeName;
        }
    }

    try {
        (new Document($db))->create(
            $_POST['reg_number'] ?? '',
            $_POST['title'] ?? '',
            $_POST['created_date'] ?? date('Y-m-d'),
            $_POST['status'] ?? 'На проверке',
            $filePath,
            (int)$_POST['id_counterparty'],
            (int)$_POST['id_type'],
            (int)$_SESSION['user_id']
        );
        header('Location: documents.php');
        exit;
    } catch (PDOException $ex) {
        $error = 'Ошибка сохранения: возможно, такой регистрационный номер уже существует.';
    }
}

$pageTitle = 'Регистрация документа';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1>Регистрация нового документа</h1>
    <a href="documents.php" class="btn btn-secondary">Назад к реестру</a>
</div>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>

<div class="card">
    <form method="POST" enctype="multipart/form-data">
        <div class="form-grid">
            <div class="form-group"><label>Регистрационный номер</label><input type="text" name="reg_number" value="АС-<?= date('Y') ?>/<?= rand(100, 999) ?>" required></div>
            <div class="form-group"><label>Дата создания</label><input type="date" name="created_date" value="<?= date('Y-m-d') ?>" required></div>
            <div class="form-group">
                <label>Контрагент</label>
                <select name="id_counterparty" required>
                    <?php foreach ($counterparties as $c): ?>
                        <option value="<?= (int)$c['id_counterparty'] ?>"><?= e($c['full_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Тип документа</label>
                <select name="id_type" required>
                    <?php foreach ($docTypes as $t): ?>
                        <option value="<?= (int)$t['id_type'] ?>"><?= e($t['type_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Статус</label>
                <select name="status">
                    <?php foreach ($statuses as $st): ?>
                        <option value="<?= e($st) ?>"><?= e($st) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label>Файл документа (необязательно)</label><input type="file" name="doc_file"></div>
        </div>
        <div class="form-group"><label>Заголовок / краткое содержание</label><input type="text" name="title" required placeholder="Например: Договор ОСАГО на служебный транспорт"></div>
        <button type="submit" class="btn btn-primary">Зарегистрировать документ</button>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>