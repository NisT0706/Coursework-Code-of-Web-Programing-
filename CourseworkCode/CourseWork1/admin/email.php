<?php
include '../includes/DatabaseConnection.php';
include '../includes/DataBaseFunctions.php';

try {
    if (isset($_POST['action']) && isset($_POST['message_id'])) {
        $result = handleMessageAction($pdo, $_POST['action'], $_POST['message_id']);
        
        if (isset($result['success'])) {
            $success = $result['success'];
        } elseif (isset($result['error'])) {
            $error = $result['error'];
        }
    }
    
    $messages = getAllMessages($pdo);
    $unreadCount = getUnreadMessagesCount($pdo);
    $title = 'Email Messages (' . $unreadCount . ' unread)';
    
    ob_start();
    include '../templates/email.html.php';
    $output = ob_get_clean();
} catch (Exception $e) {
    $title = 'Error';
    $output = 'Error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';
?>
