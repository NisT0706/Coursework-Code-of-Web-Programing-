<?php
require "login/Check.php";

if(isset($_POST['questiontext'])){
    try{
        include '../includes/DatabaseConnection.php';
        include '../includes/DataBaseFunctions.php';
        
        $imageName = uploadImage($_FILES['image'], '../images/');
        insertQuestion($pdo, $_POST['questiontext'], $imageName, $_POST['authors'], $_POST['categories']);
        header('Location: question.php');

    }catch (PDOException $e){
        $title = 'An error has occurred';
        $output = 'Error adding question: ' . $e->getMessage();
        
    }
}else{
    include '../includes/DatabaseConnection.php';
    include '../includes/DataBaseFunctions.php';

    $title = 'Add a new question';
    $authors = allAuthors($pdo);
    $categories = allCategories($pdo);
    ob_start();
    include '../templates/addquestion.html.php';
    $output = ob_get_clean();
}
include '../templates/user_layout.html.php';
?>