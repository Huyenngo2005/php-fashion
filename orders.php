<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit(); }

// Cập nhật trạng thái đơn hàng (Đã giao)
if(isset($_GET['complete'])) {
    $id = $_GET['complete'];
    mysqli_query($conn, "UPDATE orders SET status = 1 WHERE id = $id");
    header("Location: orders.php");
}

$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_date DESC");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản Lý Đơn Hàng - Admin</title>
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
            <i class="fa fa-tshirt"></i> Sản Phẩm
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
        <div class="order-card">
            <h4 class="fw-bold mb-4 text-dark"><i class="fa fa-receipt text-danger"></i> DANH SÁCH ĐƠN HÀNG</h4>
            <table class="table">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>SĐT</th>
                        <th>Tổng tiền</th>
                        <th>Ngày đặt</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($orders)): ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td class="fw-bold"><?php echo $row['customer_name']; ?></td>
                        <td><?php echo $row['customer_phone']; ?></td>
                        <td class="text-danger fw-bold"><?php echo number_format($row['total_price']); ?>đ</td>
                        <td><?php echo $row['order_date']; ?></td>
                        <td>
                            <?php if($row['status'] == 0): ?>
                                <span class="badge badge-wait p-2">Chờ xử lý</span>
                            <?php else: ?>
                                <span class="badge badge-done p-2">Đã giao</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($row['status'] == 0): ?>
                                <a href="orders.php?complete=<?php echo $row['id']; ?>" class="btn btn-sm btn-success">Duyệt đơn</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>