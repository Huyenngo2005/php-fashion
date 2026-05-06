<?php 
session_start();
if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
include '../db.php'; 

$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
    $edit_data = mysqli_fetch_assoc($res);
}

if (isset($_POST['save_product'])) {
    $id = $_POST['product_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    $image = $_POST['old_image']; 

    // --- ĐOẠN CODE UPLOAD ẢNH NÂNG CẤP ---
    if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
        // Lấy tên file gốc
        $original_name = $_FILES['image']['name'];
        // Lấy đuôi file (chuyển thành chữ thường)
        $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
        
        // Chỉ cho phép các định dạng ảnh phổ biến (Bao gồm cả WebP)
        $allowed_ext = array("jpg", "jpeg", "png", "gif", "webp");
        
        if (in_array($ext, $allowed_ext)) {
            // Tự động đổi tên ảnh để KHÔNG BAO GIỜ LỖI:
            // Lấy Tên sản phẩm, viết liền không dấu + thời gian hiện tại
            $safe_name = preg_replace('/[^a-zA-Z0-9]/', '', strtolower(strip_tags($name))); 
            $image = $safe_name . "_" . time() . "." . $ext; 
            
            // Đường dẫn lưu file
            $target = "../uploads/" . $image;
            move_uploaded_file($_FILES['image']['tmp_name'], $target);
        } else {
            echo "<script>alert('Lỗi: Chỉ chấp nhận ảnh JPG, PNG, GIF hoặc WEBP!');</script>";
        }
    }
    // ------------------------------------

    if (!empty($id)) {
        $sql = "UPDATE products SET name='$name', price='$price', description='$description', image='$image' WHERE id=$id";
    } else {
        $sql = "INSERT INTO products (name, price, description, image) VALUES ('$name', '$price', '$description', '$image')";
    }
    
    if(mysqli_query($conn, $sql)) {
        header("Location: products.php");
        exit();
    } else {
        echo "Lỗi: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo $edit_data ? "Sửa Sản Phẩm" : "Thêm Sản Phẩm"; ?> - FashionHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main-color: #ff6b6b; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 260px; height: 100vh; background: white; position: fixed; padding: 30px 20px; border-right: 1px solid #eee; }
        .admin-brand { color: var(--main-color); font-weight: 900; font-size: 22px; text-decoration: none; display: block; margin-bottom: 40px; }
        .nav-link { color: #555; font-weight: 600; padding: 12px 15px; border-radius: 12px; margin-bottom: 5px; text-decoration: none; display: block; }
        .nav-link i { width: 25px; }
        .nav-link.active { background: var(--main-color); color: white !important; }
        .nav-link:hover:not(.active) { background: #fff0f0; color: var(--main-color); }
        .main-content { margin-left: 260px; padding: 40px; }
        .admin-card { background: white; border-radius: 20px; padding: 30px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.03); max-width: 800px; }
        .btn-main { background: var(--main-color); color: white; font-weight: bold; padding: 12px; border-radius: 10px; }
        .btn-main:hover { background: #fa5252; color: white; }
    </style>
</head>
<body>

    <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
    <div class="sidebar">
        <a href="index.php" class="admin-brand"><i class="fa fa-crown"></i> FASHIONHUB</a>
        <nav class="nav flex-column">
            <a class="nav-link text-primary fw-bold mb-3" href="../index.php" target="_blank"><i class="fa fa-globe"></i> Xem Website</a>
            <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="index.php"><i class="fa fa-chart-line"></i> Tổng Quan</a>
            <a class="nav-link <?php echo ($current_page == 'products.php' || $current_page == 'product_add.php') ? 'active' : ''; ?>" href="products.php"><i class="fa fa-tshirt"></i> Sản Phẩm / Kho</a>
            <a class="nav-link <?php echo ($current_page == 'menu.php') ? 'active' : ''; ?>" href="menu.php"><i class="fa fa-list-ul"></i> Quản Lý Menu</a>
            <a class="nav-link <?php echo ($current_page == 'orders.php') ? 'active' : ''; ?>" href="orders.php"><i class="fa fa-shopping-cart"></i> Đơn Hàng</a>
            <div style="margin-top: 80px;"><a class="nav-link text-danger fw-bold" href="../logout.php"><i class="fa fa-power-off"></i> Thoát</a></div>
        </nav>
    </div>

    <div class="main-content">
        <div class="admin-card">
            <h4 class="fw-bold mb-4 text-dark">
                <i class="fa fa-plus-square text-danger"></i> 
                <?php echo $edit_data ? "SỬA SẢN PHẨM" : "THÊM SẢN PHẨM MỚI"; ?>
            </h4>

            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="product_id" value="<?php echo $edit_data['id'] ?? ''; ?>">
                <input type="hidden" name="old_image" value="<?php echo $edit_data['image'] ?? ''; ?>">

                <div class="mb-3">
                    <label class="form-label fw-bold">Tên sản phẩm</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $edit_data['name'] ?? ''; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Giá bán (VNĐ)</label>
                    <input type="number" name="price" class="form-control" value="<?php echo $edit_data['price'] ?? ''; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Hình ảnh sản phẩm</label>
                    <input type="file" name="image" class="form-control" accept=".jpg, .jpeg, .png, .gif, .webp" <?php echo $edit_data ? '' : 'required'; ?>>
                    <?php if($edit_data && $edit_data['image']): ?>
                        <div class="mt-2 text-muted">
                            Ảnh hiện tại: <img src="../uploads/<?php echo $edit_data['image']; ?>" height="50" class="rounded ms-2 border" onerror="this.src='https://via.placeholder.com/50?text=Loi'">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Mô tả ngắn</label>
                    <textarea name="description" class="form-control" rows="4"><?php echo $edit_data['description'] ?? ''; ?></textarea>
                </div>

                <button type="submit" name="save_product" class="btn btn-main w-100">
                    <?php echo $edit_data ? "LƯU THAY ĐỔI" : "LƯU VÀO CỬA HÀNG"; ?>
                </button>
            </form>
        </div>
    </div>

</body>
</html>