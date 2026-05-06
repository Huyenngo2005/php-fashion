<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sản Phẩm - FashionHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main-color: #ff6b6b; }
        .bg-main { background-color: var(--main-color); }
        .text-main { color: var(--main-color); }
        .product-card { transition: 0.3s; border: none; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
        .btn-add-cart { background-color: #333; color: white; border-radius: 8px; font-weight: bold; transition: 0.3s; }
        .btn-add-cart:hover { background-color: var(--main-color); color: white; }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg bg-main py-3 sticky-top shadow-sm">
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

    <div class="bg-white py-4 mb-5 border-bottom">
        <div class="container text-center">
            <h2 class="fw-bold text-uppercase mb-0" style="letter-spacing: 2px;">Tất Cả Sản Phẩm</h2>
            <p class="text-muted mt-2">Khám phá bộ sưu tập thời trang mới nhất của chúng tôi</p>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row g-4">
            <?php 
                // Truy vấn lấy TẤT CẢ sản phẩm, xếp mới nhất lên đầu
                $res = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
                while($row = mysqli_fetch_assoc($res)) {
                    
                    // Code phân loại bưu kiện ảnh y hệt trang chủ
                    $img = $row['image'];
                    if (strpos($img, 'http') === 0) {
                        $src = $img;
                    } elseif (strpos($img, 'uploads/') === 0) {
                        $src = $img;
                    } else {
                        $src = "uploads/" . $img;
                    }
            ?>
                <div class="col-md-3 col-sm-6">
                    <div class="card product-card h-100 bg-white shadow-sm">
                        <img src="<?php echo $src; ?>" class="card-img-top" alt="SP" style="height: 320px; object-fit: cover;">
                        
                        <div class="card-body text-center p-3">
                            <h6 class="fw-bold mb-2 text-dark text-truncate" title="<?php echo $row['name']; ?>">
                                <?php echo $row['name']; ?>
                            </h6>
                            <p class="text-danger fw-bold fs-5 mb-3">
                                <?php echo number_format($row['price']); ?>đ
                            </p>
                            <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" class="btn btn-add-cart w-100 py-2">
                                THÊM VÀO GIỎ
                            </a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
<?php include 'footer.php'; ?>
</body>
</html>