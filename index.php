<?php 
session_start();
// Khóa cửa bảo mật
if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
include '../db.php'; 

// --- 1. LẤY DỮ LIỆU THỐNG KÊ TỪ DATABASE ---

// Đếm số lượng sản phẩm
$product_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
$product_count = $product_query ? mysqli_fetch_assoc($product_query)['total'] : 0;

// Đếm số lượng khách hàng
$customer_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM customers");
$customer_count = $customer_query ? mysqli_fetch_assoc($customer_query)['total'] : 0;

// Đếm tổng số đơn hàng
$order_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders");
$order_count = $order_query ? mysqli_fetch_assoc($order_query)['total'] : 0;

// Tính tổng doanh thu (Cộng dồn cột tổng tiền của các đơn hàng)
// Giả sử cột tổng tiền của bạn tên là 'total_price'
$revenue_query = mysqli_query($conn, "SELECT SUM(total_price) as revenue FROM orders");
$total_revenue = ($revenue_query && mysqli_num_rows($revenue_query) > 0) ? mysqli_fetch_assoc($revenue_query)['revenue'] : 0;

// Lấy 5 đơn hàng mới nhất để hiển thị
$recent_orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tổng Quan Thống Kê - FashionHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main-color: #ff6b6b; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        
        /* Sidebar */
        .sidebar { width: 260px; height: 100vh; background: white; position: fixed; padding: 30px 20px; border-right: 1px solid #eee; }
        .admin-brand { color: var(--main-color); font-weight: 900; font-size: 22px; text-decoration: none; display: block; margin-bottom: 40px; }
        .nav-link { color: #555; font-weight: 600; padding: 12px 15px; border-radius: 12px; margin-bottom: 5px; text-decoration: none; display: block; }
        .nav-link i { width: 25px; }
        .nav-link.active { background: var(--main-color); color: white !important; box-shadow: 0 4px 12px rgba(255, 107, 107, 0.3); }
        .nav-link:hover:not(.active) { background: #fff0f0; color: var(--main-color); }
        
        /* Main Content */
        .main-content { margin-left: 260px; padding: 40px; }
        .admin-card { background: white; border-radius: 20px; padding: 25px; border: none; box-shadow: 0 5px 20px rgba(0,0,0,0.03); }
        
        /* Thẻ thống kê */
        .stat-card { border-radius: 15px; padding: 20px; color: white; display: flex; align-items: center; justify-content: space-between; transition: 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-icon { font-size: 40px; opacity: 0.8; }
        
        /* Màu thẻ */
        .bg-revenue { background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 99%, #fecfef 100%); color: #d63031; }
        .bg-orders { background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%); }
        .bg-products { background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%); color: #0984e3;}
        .bg-customers { background: linear-gradient(135deg, #fccb90 0%, #d57eeb 100%); }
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold m-0" style="color: var(--main-color);"><i class="fa fa-chart-pie"></i> BÁO CÁO THỐNG KÊ</h3>
            <span class="text-muted"><i class="fa fa-calendar-alt"></i> Hôm nay: <?php echo date('d/m/Y'); ?></span>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card bg-revenue shadow-sm">
                    <div>
                        <h6 class="fw-bold mb-1">TỔNG DOANH THU</h6>
                        <h3 class="fw-bold m-0"><?php echo number_format($total_revenue); ?>đ</h3>
                    </div>
                    <i class="fa fa-wallet stat-icon text-danger"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card bg-orders shadow-sm">
                    <div>
                        <h6 class="fw-bold mb-1 text-white">ĐƠN ĐẶT HÀNG</h6>
                        <h3 class="fw-bold m-0 text-white"><?php echo $order_count; ?></h3>
                    </div>
                    <i class="fa fa-shopping-bag stat-icon text-white"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card bg-products shadow-sm">
                    <div>
                        <h6 class="fw-bold mb-1">SẢN PHẨM TRONG KHO</h6>
                        <h3 class="fw-bold m-0"><?php echo $product_count; ?></h3>
                    </div>
                    <i class="fa fa-box-open stat-icon text-primary"></i>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card bg-customers shadow-sm">
                    <div>
                        <h6 class="fw-bold mb-1 text-white">KHÁCH HÀNG</h6>
                        <h3 class="fw-bold m-0 text-white"><?php echo $customer_count; ?></h3>
                    </div>
                    <i class="fa fa-users stat-icon text-white"></i>
                </div>
            </div>
        </div>

        <div class="admin-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0"><i class="fa fa-clock text-warning"></i> Đơn hàng gần đây nhất</h5>
                <a href="orders.php" class="btn btn-sm btn-outline-dark">Xem tất cả</a>
            </div>
            
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Ngày đặt</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($recent_orders && mysqli_num_rows($recent_orders) > 0): ?>
                        <?php while($order = mysqli_fetch_assoc($recent_orders)): ?>
                        <tr>
                            <td class="fw-bold text-muted">#<?php echo $order['id']; ?></td>
                            <td class="fw-bold"><?php echo $order['customer_name'] ?? 'Khách lẻ'; ?></td>
                            <td class="text-danger fw-bold"><?php echo number_format($order['total_price'] ?? 0); ?>đ</td>
                            <td><?php echo $order['created_at'] ?? 'Vừa xong'; ?></td>
                            <td>
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Đang xử lý</span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">Chưa có đơn hàng nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>