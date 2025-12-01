<?php
include '../includes/DatabaseConnection.php';
include '../includes/DataBaseFunctions.php';

try {
    $unreadCount = getUnreadMessagesCount($pdo);
} catch (Exception $e) {
    $unreadCount = 0;
}

$title = 'Student For Room';
ob_start();
include '../templates/home.html.php';
$output = ob_get_clean();
include '../templates/admin_layout.html.php';