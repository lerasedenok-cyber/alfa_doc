<?php
require_once __DIR__ . '/../includes/check_access.php';
session_unset();
session_destroy();
header('Location: login.php');
exit;