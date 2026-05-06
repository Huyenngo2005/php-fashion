<?php
session_start();
include 'db.php';

if(isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $address = $_POST['address'];

    // Kiểm tra xem SĐT đã đăng ký chưa
    $check = mysqli_query($conn, "SELECT * FROM customers WHERE phone = '$phone'");
    if(mysqli_num_rows($check) > 0) {
        $error = "Số điện thoại này đã được đăng ký!";
    } else {
        $sql = "INSERT INTO customers (fullname, phone, password, address) VALUES ('$fullname', '$phone', '$password', '$address')";
        if(mysqli_query($conn, $sql)) {
            echo "<script>alert('Đăng ký thành công! Vui lòng đăng nhập.'); window.location.href='login.php';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Ký - FashionHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background: #f8f9fa; }</style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">
    <div class="card p-5 shadow-sm rounded-4" style="width: 100%; max-width: 450px;">
        <h3 class="fw-bold text-center text-danger mb-4">ĐĂNG KÝ TÀI KHOẢN</h3>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form action="" method="POST">
            <div class="mb-3">
                <input type="text" name="fullname" class="form-control" placeholder="Họ và tên" required>
            </div>
            <div class="mb-3">
                <input type="text" name="phone" class="form-control" placeholder="Số điện thoại" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Mật khẩu" required>
            </div>
            <div class="mb-4">
                <input type="text" name="address" class="form-control" placeholder="Địa chỉ giao hàng" required>
            </div>
            <button type="submit" name="register" class="btn btn-danger w-100 fw-bold py-2">ĐĂNG KÝ</button>
        </form>
        <div class="text-center mt-3">
            Đã có tài khoản? <a href="login.php" class="text-danger text-decoration-none fw-bold">Đăng nhập</a>
        </div>
        <div class="text-center mt-2">
            <a href="index.php" class="text-muted text-decoration-none">Quay lại trang chủ</a>
        </div>
    </div>
</body>
</html>