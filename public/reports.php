<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Document.php';
require_once __DIR__ . '/../includes/check_access.php';
requireAuth();

$db = (new Database())->connect();
$stats = (new Document($db))->getStats();
$pageTitle = 'Отчёты и статистика';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <h1>Аналитические отчёты по документообороту</h1>
    <button onclick="window.print()" class="btn btn-secondary">Печать отчёта</button>
</div>
<div class="form-grid">
    <div class="card">
        <h3 style="margin-bottom: 12px;">Распределение по статусам</h3>
        <table>
            <thead><tr><th>Статус документа</th><th>Количество</th></tr></thead>
            <tbody>
            <?php foreach ($stats['by_status'] as $row): ?>
                <tr><td><?= e($row['status']) ?></td><td><strong><?= (int)$row['cnt'] ?></strong></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card">
        <h3 style="margin-bottom: 12px;">Количество документов по типам</h3>
        <table>
            <thead><tr><th>Тип документа</th><th>Количество</th></tr></thead>
            <tbody>
            <?php foreach ($stats['by_type'] as $row): ?>
                <tr><td><?= e($row['type_name']) ?></td><td><strong><?= (int)$row['cnt'] ?></strong></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>