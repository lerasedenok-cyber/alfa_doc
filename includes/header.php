<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'СЭД АО «АльфаСтрахование»') ?></title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="container topbar-inner">
        <div class="brand">
            <span class="brand-badge">АС</span>
            <div>
                <div class="brand-title">АльфаСтрахование</div>
                <div class="brand-sub">Система документооборота</div>
            </div>
        </div>
        <nav class="nav">
            <a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">Главная</a>
            <a href="documents.php" class="<?= str_starts_with($currentPage, 'document') ? 'active' : '' ?>">Документы</a>
            <a href="counterparties.php" class="<?= str_starts_with($currentPage, 'counterpart') ? 'active' : '' ?>">Контрагенты</a>
            <a href="approvals.php" class="<?= str_starts_with($currentPage, 'approval') ? 'active' : '' ?>">Согласования</a>
            <a href="reports.php" class="<?= $currentPage === 'reports.php' ? 'active' : '' ?>">Отчёты</a>
            <?php if (isAdmin()): ?>
                <a href="doc_types.php" class="<?= $currentPage === 'doc_types.php' ? 'active' : '' ?>">Типы документов</a>
                <a href="users.php" class="<?= $currentPage === 'users.php' ? 'active' : '' ?>">Пользователи</a>
            <?php endif; ?>
        </nav>
        <div class="user-box">
            <div class="user-info">
                <strong><?= e($_SESSION['user_name'] ?? '') ?></strong>
                <span><?= e($_SESSION['user_role'] ?? '') ?></span>
            </div>
            <a href="logout.php" class="btn btn-outline">Выход</a>
        </div>
    </div>
</header>
<main class="container main-content">