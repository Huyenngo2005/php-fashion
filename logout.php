<?php
session_start();

// 1. Xóa hết các biến Session (đăng nhập, giỏ hàng...)
session_unset();

// 2. Hủy bỏ Session
session_destroy();

// 3. Quay trở về trang chủ khách hàng
header("Location: index.php");
exit();
?>