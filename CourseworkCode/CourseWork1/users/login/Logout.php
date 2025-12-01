<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Destroy tất cả session data
session_unset();
session_destroy();
// Redirect về trang chủ với thông báo đăng xuất thành công
header("Location: ../../index.php?message=logout_success");
exit();
?>