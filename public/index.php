<?php
require_once __DIR__ . '/../includes/check_access.php';
header('Location: ' . (isLoggedIn() ? 'dashboard.php' : 'login.php'));
exit;