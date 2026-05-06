<?php
session_start();
include '../db.php';

// Nếu đã đăng nhập rồi thì cho vô thẳng Dashboard luôn
if(isset($_SESSION['admin_logged_in'])) {
    header("Location: index.php");
    exit();
}

$error = '';

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Kiểm tra tài khoản trong database
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0) {
        // Đăng nhập thành công -> Tạo session
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user'] = $username;
        header("Location: index.php"); // Chuyển hướng vào trang quản trị
        exit();
    } else {
        $error = 'Sai tên đăng nhập hoặc mật khẩu!';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập  - FashionHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); width: 100%; max-width: 400px; }
        .login-logo { color: #ff6b6b; font-size: 28px; font-weight: 900; text-align: center; margin-bottom: 30px; letter-spacing: 1px; }
        .form-control { border-radius: 10px; padding: 12px 15px; margin-bottom: 20px; }
        .btn-login { background-color: #ff6b6b; color: white; border-radius: 10px; padding: 12px; font-weight: bold; width: 100%; border: none; }
        .btn-login:hover { background-color: #fa5252; }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-logo"><i class="fa fa-crown"></i> FASHIONHUB</div>
        
        <?php if($error != ''): ?>
            <div class="alert alert-danger text-center p-2 rounded-3"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <label class="form-label fw-bold text-secondary">Tài khoản quản trị</label>
            <input type="text" name="username" class="form-control" placeholder="Nhập admin..." required>
            
            <label class="form-label fw-bold text-secondary">Mật khẩu</label>
            <input type="password" name="password" class="form-control" placeholder="Nhập 123456..." required>
            
            <button type="submit" name="login" class="btn btn-login mt-2">ĐĂNG NHẬP</button>
        </form>
        <div class="text-center mt-4">
            <a href="../index.php" class="text-muted text-decoration-none"><i class="fa fa-arrow-left"></i> Quay lại trang chủ</a>
        </div>
    </div>

</body>
</html>