<?php
require_once __DIR__ . '/../includes/functions.php';
session_destroy();
header('Location: /unipair/admin/admin-login.php');
exit;
?>