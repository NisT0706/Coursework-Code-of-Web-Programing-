<?php
require "login/Check.php";
try{
    include '../includes/DatabaseConnection.php';
    include '../includes/DataBaseFunctions.php';

    deleteQuestion($pdo, $_POST['id']);
    header('Location: question.php');
}catch(PDOException $e){
    $title = 'An error has occurred';
    $output = 'Unable to connect to delete question: ' .$e->getMessage();
    include'../templates/user_layout.html.php';
}
