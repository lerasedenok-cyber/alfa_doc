<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Approval.php';
require_once __DIR__ . '/../classes/Document.php';
require_once __DIR__ . '/../includes/check_access.php';
requireAuth();

$db = (new Database())->connect();
$docs = (new Document($db))->readAll();
$selectedDoc = (int)($_GET['doc_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    (new Approval($db))->create(
        $_POST['stage_name'] ?? '',
        $_POST['review_date'] ?? date('Y-m-d'),
        $_POST['decision'] ?? 'Согласовано',
        $_POST['comment'] ?? '',
        (int)$_POST['id_document']
    );
    header('Location: approvals.php');
    exit;
}

$pageTitle = 'Новое согласование';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1>Добавление этапа согласования</h1>
    <a href="approvals.php" class="btn btn-secondary">Назад к журналу</a>
</div>
<div class="card">
    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Документ</label>
                <select name="id_document" required>
                    <?php foreach ($docs as $d): ?>
                        <option value="<?= (int)$d['id_document'] ?>" <?= (int)$d['id_document'] === $selectedDoc ? 'selected' : '' ?>>
                            <?= e($d['reg_number']) ?> — <?= e($d['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label>Этап проверки</label><input type="text" name="stage_name" required placeholder="Например: Юридическая экспертиза"></div>
            <div class="form-group"><label>Дата рассмотрения</label><input type="date" name="review_date" value="<?= date('Y-m-d') ?>" required></div>
            <div class="form-group">
                <label>Решение</label>
                <select name="decision">
                    <option value="Согласовано">Согласовано</option>
                    <option value="На доработке">На доработке</option>
                    <option value="Отклонено">Отклонено</option>
                </select>
            </div>
        </div>
        <div class="form-group"><label>Комментарий проверяющего</label><textarea name="comment" rows="3"></textarea></div>
        <button type="submit" class="btn btn-primary">Сохранить решение</button>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>