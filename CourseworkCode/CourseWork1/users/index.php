<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require "login/Check.php";

// Hiển thị thông tin user đã đăng nhập
$title = 'User Dashboard';
ob_start();
include '../templates/user_home.html.php';
$output = ob_get_clean();
include '../templates/user_layout.html.php';