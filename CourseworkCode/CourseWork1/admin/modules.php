<?php
include '../includes/DatabaseConnection.php';
include '../includes/DataBaseFunctions.php';

try {
    // Xử lý các action
    if (isset($_POST['action'])) {
        $result = null;
        
        if ($_POST['action'] === 'add_category') {
            $result = handleCategoryAdd($pdo, $_POST['categoryName']);
        } elseif ($_POST['action'] === 'edit_category' && isset($_POST['category_id']) && isset($_POST['categoryName'])) {
            $result = handleCategoryEdit($pdo, $_POST['category_id'], $_POST['categoryName']);
        } elseif ($_POST['action'] === 'delete_category' && isset($_POST['category_id'])) {
            $result = handleCategoryDelete($pdo, $_POST['category_id']);
        }
        
        if ($result) {
            if (isset($result['success'])) {
                $success = $result['success'];
            } elseif (isset($result['error'])) {
                $error = $result['error'];
            }
        }
    }
    
    $categories = allCategories($pdo);
    $unreadCount = getUnreadMessagesCount($pdo);
    $title = 'Modules Management';
    
    ob_start();
    include '../templates/modules.html.php';
    $output = ob_get_clean();
} catch (Exception $e) {
    $title = 'Error';
    $output = 'Error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';
?>
