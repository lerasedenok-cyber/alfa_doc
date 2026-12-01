<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Document.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../includes/check_access.php';
requireAuth();

$db = (new Database())->connect();
$docModel = new Document($db);
$stats = $docModel->getStats();
$recentDocs = array_slice($docModel->readAll(), 0, 5);
$usersList = isAdmin() ? (new User($db))->readAll() : [];

$pageTitle = 'Главная панель';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
    <div>
        <h1>Панель управления документооборотом</h1>
        <p style="color: #6b7280; font-size: 14px;">Подразделение: <?= e($_SESSION['user_department'] ?? '') ?> &middot; Роль: <?= e($_SESSION['user_role'] ?? '') ?></p>
    </div>
    <a href="document_add.php" class="btn btn-primary">+ Новый документ</a>
</div>

<?php if (($_GET['error'] ?? '') === 'access_denied'): ?>
    <div class="alert alert-error">Недостаточно прав для доступа к административному разделу.</div>
<?php endif; ?>

<div class="stats-grid">
    <div class="stat-card"><div class="stat-label">Всего документов</div><div class="stat-value"><?= $stats['total_docs'] ?></div></div>
    <div class="stat-card"><div class="stat-label">Согласовано</div><div class="stat-value"><?= $stats['approved_docs'] ?></div></div>
    <div class="stat-card"><div class="stat-label">На проверке / доработке</div><div class="stat-value"><?= $stats['pending_docs'] ?></div></div>
    <div class="stat-card"><div class="stat-label">Контрагентов в базе</div><div class="stat-value"><?= $stats['total_counterparties'] ?></div></div>
</div>

<div class="card">
    <div class="page-header" style="margin-bottom: 12px;">
        <h3>Последние зарегистрированные документы</h3>
        <a href="documents.php" class="btn btn-secondary btn-sm">Все документы</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Рег. №</th><th>Название</th><th>Тип</th><th>Контрагент</th><th>Дата</th><th>Статус</th></tr>
            </thead>
            <tbody>
            <?php foreach ($recentDocs as $d): ?>
                <tr>
                    <td><strong><?= e($d['reg_number']) ?></strong></td>
                    <td><?= e($d['title']) ?></td>
                    <td><?= e($d['type_name']) ?></td>
                    <td><?= e($d['counterparty_name']) ?></td>
                    <td><?= e($d['created_date']) ?></td>
                    <td><span class="badge badge-info"><?= e($d['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (isAdmin()): ?>
<div class="card">
    <div class="page-header" style="margin-bottom: 12px;">
        <h3>Учётные записи сотрудников (панель администратора)</h3>
        <a href="users.php" class="btn btn-secondary btn-sm">Управление пользователями</a>
    </div>
    <p style="font-size: 13px; color: #6b7280; margin-bottom: 10px;">Для демонстрации работы курсового проекта стандартный тестовый пароль всех учётных записей: <b>password</b></p>
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>ФИО</th><th>Логин</th><th>Роль</th><th>Подразделение</th></tr></thead>
            <tbody>
            <?php foreach ($usersList as $u): ?>
                <tr>
                    <td><?= (int)$u['id_user'] ?></td>
                    <td><?= e($u['full_name']) ?></td>
                    <td><?= e($u['login']) ?></td>
                    <td><span class="badge <?= $u['role'] === 'Администратор' ? 'badge-bad' : 'badge-ok' ?>"><?= e($u['role']) ?></span></td>
                    <td><?= e($u['department']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>