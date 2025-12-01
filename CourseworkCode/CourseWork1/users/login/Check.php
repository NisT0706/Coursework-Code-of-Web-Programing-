<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["Authorised"]) || $_SESSION["Authorised"] != "Y") {
    header("Location: login/login.php");
    exit();
}

// Kiểm tra xem có đầy đủ thông tin user không
if (!isset($_SESSION["user_id"]) || !isset($_SESSION["username"]) || !isset($_SESSION["email"])) {
    // Nếu thiếu thông tin, log out và yêu cầu đăng nhập lại
    session_destroy();
    header("Location: login/login.php?error=session");
    exit();
}
?>