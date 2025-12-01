<?php
include '../includes/DatabaseConnection.php';
include '../includes/DataBaseFunctions.php';

try {
    if (isset($_POST['send_message'])) {
        $result = handleSendMessage($pdo, $_POST['user_name'], $_POST['user_email'], $_POST['subject'], $_POST['message']);
        
        if (isset($result['success'])) {
            $success = $result['success'];
        } elseif (isset($result['error'])) {
            $error = $result['error'];
        }
    }
    
    $title = 'Connect with Admin';
    ob_start();
    include '../templates/connect_admin.html.php';
    $output = ob_get_clean();
} catch (Exception $e) {
    $title = 'Error';
    $output = 'Error: ' . $e->getMessage();
}

include '../templates/user_layout.html.php';