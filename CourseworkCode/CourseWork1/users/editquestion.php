<?php
require "login/Check.php";
include '../includes/DatabaseConnection.php';
include '../includes/DataBaseFunctions.php';
try{
    if(isset($_POST['questiontext'])){
        // Xử lý upload ảnh mới (nếu có)
        $imageName = $_POST['current_image'] ?? null; // Giữ ảnh cũ nếu không có ảnh mới
        
        if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
            $imageName = uploadImage($_FILES['image'], '../images/');
        }
        
        // Cập nhật question với tất cả các trường
        updateQuestionFull($pdo, $_POST['questionid'], $_POST['questiontext'], $imageName, $_POST['authors'], $_POST['categories']);
        header('Location: question.php');
    }else{
        $question = getQuestion($pdo, $_GET['id']);
        $authors = allAuthors($pdo);
        $categories = allCategories($pdo);
        $title = 'Edit Question';

        ob_start();
        include '../templates/editquestion.html.php';
        $output = ob_get_clean();
    }
}catch (PDOException $e){
    $title = 'An error has occurred';
    $output = 'Error editing question: ' . $e->getMessage();
}catch (Exception $e){
    $title = 'An error has occurred';
    $output = 'Error: ' . $e->getMessage();
}
include '../templates/user_layout.html.php';
?>