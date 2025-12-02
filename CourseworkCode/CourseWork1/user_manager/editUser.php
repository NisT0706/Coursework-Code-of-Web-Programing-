<?php
include '../includes/DatabaseConnection.php';
include '../includes/DataBaseFunctions.php';

try {
    // Xử lý các action
    if (isset($_POST['action'])) {
        $result = null;
        
        if ($_POST['action'] === 'add_user') {
            $result = handleUserAdd($pdo, $_POST['username'], $_POST['email'], $_POST['password'], $_POST['full_name']);
        } elseif ($_POST['action'] === 'delete_user' && isset($_POST['user_id'])) {
            $result = handleUserDelete($pdo, $_POST['user_id']);
        } elseif ($_POST['action'] === 'toggle_status' && isset($_POST['user_id']) && isset($_POST['is_active'])) {
            $result = handleUserStatusToggle($pdo, $_POST['user_id'], $_POST['is_active']);
        }
        
        if ($result) {
            if (isset($result['success'])) {
                $success = $result['success'];
            } elseif (isset($result['error'])) {
                $error = $result['error'];
            }
        }
    }
    
    $users = getAllUsers($pdo);
    $title = 'User Manager';
    
    ob_start();
    include '../templates/edit_userManager_home.html.php';
    $output = ob_get_clean();
} catch (Exception $e) {
    $title = 'Error';
    $output = 'Error: ' . $e->getMessage();
}

include '../templates/userManager_layout.html.php';