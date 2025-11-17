<?php
// auth_check.php
session_start();

if (!isset($_SESSION['user'])) {
    header('HTTP/1.1 401 Unauthorized');
    exit('Unauthorized');
}

header('Content-Type: application/json');
echo json_encode(['user' => $_SESSION['user']]);
?>