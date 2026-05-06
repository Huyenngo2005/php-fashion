<?php 
session_start();
include '../db.php'; 

// Kiểm tra bảo mật
if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// XỬ LÝ XÓA SẢN PHẨM
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Tìm ảnh để xóa luôn file ảnh trong máy
    $img_query = mysqli_query($conn, "SELECT image FROM products WHERE id = $id");
    if ($img_row = mysqli_fetch_assoc($img_query)) {
        $file_path = "../" . $img_row['image'];
        if (file_exists($file_path) && strpos($img_row['image'], 'http') === false) {
            unlink($file_path); 
        }
    }

    // Xóa trong database
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    header("Location: products.php");
}

// LẤY DANH SÁCH SẢN PHẨM
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Sản Phẩm - FashionHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main-color: #ff6b6b; --bg-light: #f8f9fa; }
        body { background-color: var(--bg-light); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        .sidebar { width: 260px; height: 100vh; background: white; position: fixed; padding: 30px 20px; border-right: 1px solid #eee; }
        .admin-brand { color: var(--main-color); font-weight: 900; font-size: 22px; text-transform: uppercase; text-decoration: none; display: block; margin-bottom: 40px; letter-spacing: -1px; }
        .nav-link { color: #555; font-weight: 600; padding: 12px 15px; border-radius: 12px; margin-bottom: 5px; transition: 0.3s; text-decoration: none; display: block; }
        .nav-link i { margin-right: 10px; width: 20px; text-align: center; }
        .nav-link.active { background: var(--main-color); color: white; box-shadow: 0 4px 12px rgba(255, 107, 107, 0.3); }
        .nav-link:hover:not(.active) { background: #fff0f0; color: var(--main-color); }

        .main-content { margin-left: 260px; padding: 40px; }
        .admin-card { background: white; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); padding: 30px; }
        .page-title { font-weight: 800; color: #2d3436; }
        .btn-main { background: var(--main-color); color: white; border-radius: 10px; font-weight: bold; padding: 10px 20px; text-decoration: none; }
        .btn-main:hover { background: #fa5252; color: white; }
        
        .table img { width: 60px; height: 80px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .table th { background: #fff0f0; color: var(--main-color); border-bottom: none; }
        .table td { vertical-align: middle; }
    </style>
</head>
<body>

    <?php 
// Tuyệt chiêu PHP: Lấy tên file hiện tại (ví dụ: đang ở orders.php thì nó lấy chữ orders.php)
$current_page = basename($_SERVER['PHP_SELF']); 
?>
<div class="sidebar">
    <a href="index.php" class="admin-brand"><i class="fa fa-crown"></i> FASHIONHUB</a>
    <nav class="nav flex-column">
        <a class="nav-link text-primary fw-bold mb-3" href="../index.php" target="_blank">
            <i class="fa fa-globe"></i> Xem Website
        </a>
        
        <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php">
            <i class="fa fa-chart-line"></i> Tổng Quan
        </a>
        
        <a class="nav-link <?php echo ($current_page == 'products.php' || $current_page == 'product_add.php') ? 'active' : ''; ?>" href="products.php">
            <i class="fa fa-tshirt"></i> Sản Phẩm/Kho
        </a>
        
        <a class="nav-link <?php echo ($current_page == 'menu.php') ? 'active' : ''; ?>" href="menu.php">
            <i class="fa fa-list-ul"></i> Quản Lý Menu
        </a>
        
        <a class="nav-link <?php echo ($current_page == 'orders.php') ? 'active' : ''; ?>" href="orders.php">
            <i class="fa fa-shopping-cart"></i> Đơn Hàng
        </a>

        <div style="margin-top: 80px;">
            <a class="nav-link text-danger fw-bold" href="../logout.php"><i class="fa fa-power-off"></i> Thoát</a>
        </div>
    </nav>
</div>

    <div class="main-content">
        <div class="admin-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="page-title m-0"><i class="fa fa-boxes text-danger"></i> KHO SẢN PHẨM</h3>
                <a href="product_add.php" class="btn-main"><i class="fa fa-plus-circle me-1"></i> Thêm Sản Phẩm Mới</a>
            </div>

            <table class="table table-hover mt-3">
                <thead>
                    <tr>
                        <th width="5%">STT</th>
                        <th width="15%">Hình ảnh</th>
                        <th width="35%">Tên Sản Phẩm</th>
                        <th width="20%">Giá bán</th>
                        <th width="25%" class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $stt = 1; while($row = mysqli_fetch_assoc($products)): ?>
                    <tr>
                        <td class="fw-bold text-muted">#<?php echo $stt++; ?></td>
                        <td>
                           <?php
    $img = $row['image'];
    if (strpos($img, 'http') === 0) {
        $src = $img;
    } elseif (strpos($img, 'uploads/') === 0) {
        $src = "../" . $img;
    } else {
        $src = "../uploads/" . $img;
    }
?>
<img src="<?php echo $src; ?>" alt="Ảnh SP" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                        </td>
                        <td class="fw-bold"><?php echo $row['name']; ?></td>
                        <td class="text-danger fw-bold fs-5"><?php echo number_format($row['price']); ?>đ</td>
                        <td class="text-center">
                            <a href="product_add.php?edit=<?php echo $row['id']; ?>" class="btn btn-outline-primary btn-sm">
                            <i class="fa fa-edit"></i> Sửa</a>
                            <a href="products.php?delete=<?php echo $row['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Xóa sản phẩm này vĩnh viễn?')"><i class="fa fa-trash"></i> Xóa</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>