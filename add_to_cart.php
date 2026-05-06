<?php
session_start();

// 1. Kiểm tra xem có nhận được ID sản phẩm không
if(isset($_GET['id'])) {
    $id = $_GET['id'];

    // 2. Nếu giỏ hàng chưa tồn tại thì tạo mới là một mảng trống
    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    // 3. Nếu sản phẩm đã có trong giỏ thì tăng số lượng, chưa có thì đặt là 1
    if(isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }
}

// 4. QUAN TRỌNG: Sau khi xong phải quay về trang chủ ngay
header("Location: index.php");
exit(); // Dòng này cực kỳ quan trọng để dừng code lại
?>