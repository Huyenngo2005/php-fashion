<?php
session_start();
include 'db.php';

// Xử lý khi người dùng bấm Gửi tin nhắn
$success_msg = '';
if(isset($_POST['send_contact'])) {
    // Trong thực tế sẽ lưu vào database hoặc gửi email, ở đây làm hiệu ứng thông báo thành công
    $success_msg = "Cảm ơn bạn! Tin nhắn của bạn đã được gửi. Chúng tôi sẽ phản hồi sớm nhất.";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Liên Hệ - FashionHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main-color: #ff6b6b; }
        .bg-main { background-color: var(--main-color); }
        .text-main { color: var(--main-color); }
        .contact-icon { font-size: 2rem; color: var(--main-color); margin-bottom: 15px; }
        .contact-box { padding: 30px; border-radius: 15px; background: white; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; height: 100%; }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg bg-main py-3 sticky-top">
        <div class="container">
            <a class="navbar-brand text-white fw-bold fs-3" href="index.php">FASHIONHUB</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto align-items-center">
                    
                    <?php
                        $menu_query = mysqli_query($conn, "SELECT * FROM menus ORDER BY menu_order ASC");
                        while($m = mysqli_fetch_assoc($menu_query)):
                    ?>
                        <li class="nav-item">
                            <a class="nav-link text-white fw-bold me-3 text-uppercase" href="<?php echo $m['menu_link']; ?>">
                                <?php echo $m['menu_name']; ?>
                            </a>
                        </li>
                    <?php endwhile; ?>

                    <li class="nav-item">
                        <a class="nav-link position-relative text-white fw-bold me-3" href="checkout.php">
                            GIỎ HÀNG
                            <span class="badge rounded-pill bg-white text-danger position-absolute top-0 start-100 translate-middle">
                                <?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>
                            </span>
                        </a>
                    </li>

                    <?php if(isset($_SESSION['admin_logged_in'])): ?>
                        <li class="nav-item ms-3">
                            <span class="text-white fw-bold me-3">👋 Chào, <?php echo isset($_SESSION['admin_username']) ? $_SESSION['admin_username'] : 'Admin'; ?></span>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-warning text-dark fw-bold btn-sm me-2" href="admin/index.php">
                                <i class="fa fa-cog"></i> VÀO ADMIN
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-light btn-sm" href="logout.php">THOÁT</a>
                        </li>
                    <?php elseif(isset($_SESSION['customer_name'])): ?>
                        <li class="nav-item ms-3">
                            <span class="text-white fw-bold me-3">👋 Chào, <?php echo $_SESSION['customer_name']; ?></span>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-light btn-sm" href="logout.php">THOÁT</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-3">
                            <a class="btn btn-light text-danger fw-bold me-2 btn-sm" href="login.php">ĐĂNG NHẬP</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-light fw-bold btn-sm" href="register.php">ĐĂNG KÝ</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-uppercase">Liên Hệ Với Chúng Tôi</h2>
            <p class="text-muted">Đội ngũ FashionHub luôn sẵn sàng hỗ trợ bạn 24/7</p>
        </div>

        <?php if($success_msg != ''): ?>
            <div class="alert alert-success text-center fw-bold rounded-pill"><?php echo $success_msg; ?></div>
        <?php endif; ?>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="contact-box">
                    <i class="fa fa-map-marker-alt contact-icon"></i>
                    <h5 class="fw-bold">Địa chỉ</h5>
                    <p class="text-muted mb-0">Học viện Công nghệ Bưu chính Viễn thông, Hà Nội</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-box">
                    <i class="fa fa-phone-alt contact-icon"></i>
                    <h5 class="fw-bold">Điện thoại</h5>
                    <p class="text-muted mb-0">Hotline: 0123 456 789<br>CSKH: 0987 654 321</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="contact-box">
                    <i class="fa fa-envelope contact-icon"></i>
                    <h5 class="fw-bold">Email</h5>
                    <p class="text-muted mb-0">support@fashionhub.com<br>contact@fashionhub.com</p>
                </div>
            </div>
        </div>

        <div class="row bg-white rounded-4 shadow-sm overflow-hidden">
            <div class="col-md-6 p-0">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3725.292513286008!2d105.784862974768!3d20.98090848942289!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135acce762c2bb9%3A0xbb64e14683ccd786!2zSOG7jWMgdmnhu4duIEPDtG5nIG5naOG7hyBCxrB1IGNow61uaCBWaeG7hW4gdGjDtG5n!5e0!3m2!1svi!2s!4v1700000000000!5m2!1svi!2s" width="100%" height="100%" style="border:0; min-height: 400px;" allowfullscreen="" loading="lazy"></iframe>
            </div>
            <div class="col-md-6 p-5">
                <h4 class="fw-bold mb-4">Gửi Lời Nhắn Cho Chúng Tôi</h4>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Họ và tên</label>
                        <input type="text" name="fullname" class="form-control" required placeholder="Nhập tên của bạn">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Số điện thoại / Email</label>
                        <input type="text" name="contact_info" class="form-control" required placeholder="Nhập email hoặc SĐT">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Nội dung tin nhắn</label>
                        <textarea name="message" class="form-control" rows="4" required placeholder="Bạn cần chúng tôi hỗ trợ gì?"></textarea>
                    </div>
                    <button type="submit" name="send_contact" class="btn btn-danger w-100 fw-bold py-2" style="background-color: var(--main-color); border: none;">
                        <i class="fa fa-paper-plane me-2"></i> GỬI TIN NHẮN
                    </button>
                </form>
            </div>
        </div>
    </div>
<?php include 'footer.php'; ?>
</body>
</html>