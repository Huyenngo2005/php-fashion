<?php 
session_start();
// --- ĐOẠN KHÓA CỬA ---
if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
// ----------------------
include '../db.php'; 

// --- 1. XỬ LÝ XÓA MENU ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM menus WHERE id = $id");
    header("Location: menu.php");
}

// --- 2. XỬ LÝ THÊM HOẶC CẬP NHẬT MENU ---
if (isset($_POST['save_menu'])) {
    $name = $_POST['menu_name'];
    $link = $_POST['menu_link'];
    $order = $_POST['menu_order'];
    $id = $_POST['menu_id'];

    if (!empty($id)) {
        // Nếu có ID thì là cập nhật
        mysqli_query($conn, "UPDATE menus SET menu_name='$name', menu_link='$link', menu_order='$order' WHERE id=$id");
    } else {
        // Không có ID thì là thêm mới
        mysqli_query($conn, "INSERT INTO menus (menu_name, menu_link, menu_order) VALUES ('$name', '$link', '$order')");
    }
    header("Location: menu.php");
}

// --- 3. LẤY DỮ LIỆU ĐỂ SỬA ---
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM menus WHERE id = $id");
    $edit_data = mysqli_fetch_assoc($res);
}

// --- 4. LẤY DANH SÁCH MENU HIỂN THỊ ---
$menus = mysqli_query($conn, "SELECT * FROM menus ORDER BY menu_order ASC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Menu - FashionHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main-color: #ff6b6b; --bg-light: #f8f9fa; }
        body { background-color: var(--bg-light); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* CSS cho Sidebar */
        .sidebar { width: 260px; height: 100vh; background: white; position: fixed; padding: 30px 20px; border-right: 1px solid #eee; left: 0; top: 0; }
        .admin-brand { color: var(--main-color); font-weight: 900; font-size: 22px; text-decoration: none; display: block; margin-bottom: 40px; }
        .nav-link { color: #555; font-weight: 600; padding: 12px 15px; border-radius: 12px; margin-bottom: 5px; transition: 0.3s; }
        .nav-link i { margin-right: 10px; width: 20px; text-align: center; }
        .nav-link.active { background: var(--main-color); color: white !important; box-shadow: 0 4px 12px rgba(255, 107, 107, 0.3); }
        .nav-link:hover:not(.active) { background: #fff0f0; color: var(--main-color); }
        
        /* CSS đẩy nội dung sang phải */
        .main-content { margin-left: 260px; padding: 40px; }
        
        /* CSS của phần Menu */
        .admin-card { background: white; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); border: none; padding: 30px; }
        .btn-main { background: var(--main-color); color: white; border-radius: 10px; font-weight: bold; }
        .btn-main:hover { background: #fa5252; color: white; }
        .table thead { background: #fdf2f2; color: var(--main-color); }
        .text-pink { color: var(--main-color) !important; }
    </style>
</head>
<body>

    <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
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
                <i class="fa fa-tshirt"></i> Sản Phẩm / Kho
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
                <h3 class="fw-bold text-pink m-0"><i class="fa fa-folder-open"></i> QUẢN LÝ MENU WEBSITE</h3>
            </div>

            <div class="bg-light p-4 rounded-4 mb-4 border">
                <h5 class="fw-bold mb-3"><?php echo $edit_data ? "Sửa Menu: " . $edit_data['menu_name'] : "➕ Thêm Menu Mới"; ?></h5>
                <form action="menu.php" method="POST" class="row g-3">
                    <input type="hidden" name="menu_id" value="<?php echo $edit_data['id'] ?? ''; ?>">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Tên hiển thị</label>
                        <input type="text" name="menu_name" class="form-control" placeholder="VD: SHOP" value="<?php echo $edit_data['menu_name'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Liên kết (Link)</label>
                        <input type="text" name="menu_link" class="form-control" placeholder="VD: shop.php" value="<?php echo $edit_data['menu_link'] ?? ''; ?>" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Thứ tự</label>
                        <input type="number" name="menu_order" class="form-control" placeholder="1, 2, 3..." value="<?php echo $edit_data['menu_order'] ?? '0'; ?>">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" name="save_menu" class="btn btn-main w-100 py-2">
                            <i class="fa fa-save"></i> <?php echo $edit_data ? "Cập nhật" : "Thêm Menu"; ?>
                        </button>
                    </div>
                </form>
            </div>

            <table class="table table-hover align-middle mt-2">
                <thead>
                    <tr>
                        <th width="10%">Thứ tự</th>
                        <th width="30%">Tên Menu</th>
                        <th width="30%">Liên kết</th>
                        <th width="30%" class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($menus)): ?>
                    <tr>
                        <td><span class="badge bg-secondary rounded-pill px-3"><?php echo $row['menu_order']; ?></span></td>
                        <td class="fw-bold text-uppercase"><?php echo $row['menu_name']; ?></td>
                        <td class="text-pink"><?php echo $row['menu_link']; ?></td>
                        <td class="text-center">
                            <a href="menu.php?edit=<?php echo $row['id']; ?>" class="btn btn-outline-primary btn-sm me-2"><i class="fa fa-edit"></i> Sửa</a>
                            <a href="menu.php?delete=<?php echo $row['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Bạn chắc chắn muốn xóa?')"><i class="fa fa-trash"></i> Xóa</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>