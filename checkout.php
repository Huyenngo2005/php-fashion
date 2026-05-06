<?php
session_start();
include 'db.php';

$success_msg = '';

// 1. Nếu giỏ hàng trống thì bắt quay lại trang chủ
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

// 2. Tính tổng tiền thật từ Database
$total_price = 0;
foreach($_SESSION['cart'] as $id => $qty) {
    $res = mysqli_query($conn, "SELECT price FROM products WHERE id = $id");
    if($res && mysqli_num_rows($res) > 0){
        $p = mysqli_fetch_assoc($res);
        $total_price += $p['price'] * $qty;
    }
}

// 3. XỬ LÝ KHI KHÁCH NHẤN NÚT ĐẶT HÀNG
if (isset($_POST['place_order'])) {
    $name = $_POST['fullname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $payment_method = $_POST['payment_method']; // Lấy phương thức thanh toán từ giao diện
    
    // Lưu vào bảng orders (Đã thêm cột payment_method)
    $sql_order = "INSERT INTO orders (customer_name, customer_phone, customer_address, total_price, payment_method) 
                  VALUES ('$name', '$phone', '$address', '$total_price', '$payment_method')";
    
    if (mysqli_query($conn, $sql_order)) {
        $order_id = mysqli_insert_id($conn); // Lấy ID đơn hàng vừa tạo
        
        // Lưu chi tiết từng món vào bảng order_details
        foreach ($_SESSION['cart'] as $product_id => $qty) {
            $res_p = mysqli_query($conn, "SELECT price FROM products WHERE id = $product_id");
            $p_info = mysqli_fetch_assoc($res_p);
            $price = $p_info['price'];
            
            $sql_detail = "INSERT INTO order_details (order_id, product_id, quantity, price) 
                           VALUES ('$order_id', '$product_id', '$qty', '$price')";
            mysqli_query($conn, $sql_detail);
            mysqli_query($conn, "UPDATE products SET stock = stock - $qty WHERE id = $product_id");
        }
        
        // Xóa giỏ hàng sau khi đặt thành công
        unset($_SESSION['cart']);
        $success_msg = "🎉 Đặt hàng thành công! Mã đơn hàng của bạn là #" . $order_id;
    } else {
        echo "<script>alert('Lỗi đặt hàng: " . mysqli_error($conn) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh Toán - FashionHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main-color: #ff6b6b; }
        .bg-main { background-color: var(--main-color); }
        .payment-box { border: 1px solid #ddd; padding: 15px; border-radius: 10px; cursor: pointer; transition: 0.3s; margin-bottom: 10px; }
        .payment-box:hover { border-color: var(--main-color); background-color: #fffafb; }
        .payment-box input[type="radio"] { accent-color: var(--main-color); transform: scale(1.2); }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg bg-main py-3 shadow-sm">
        <div class="container">
            <a class="navbar-brand text-white fw-bold fs-3" href="index.php">FASHIONHUB</a>
            <a class="btn btn-outline-light btn-sm ms-auto" href="index.php"><i class="fa fa-arrow-left"></i> TIẾP TỤC MUA SẮM</a>
        </div>
    </nav>

    <div class="container py-5">
        <?php if($success_msg != ''): ?>
            <div class="text-center bg-white p-5 rounded-4 shadow-sm">
                <i class="fa fa-check-circle text-success" style="font-size: 80px;"></i>
                <h2 class="fw-bold mt-4"><?php echo $success_msg; ?></h2>
                <p class="text-muted fs-5">Cảm ơn bạn đã mua sắm tại FashionHub. Chúng tôi sẽ liên hệ sớm nhất!</p>
                <a href="shop.php" class="btn btn-danger btn-lg mt-3 px-5" style="background: var(--main-color); border:none;">Quay Lại Cửa Hàng</a>
            </div>
        <?php else: ?>
            
            <h2 class="fw-bold mb-4">Hoàn Tất Đơn Hàng</h2>
            
            <form action="" method="POST" class="row g-4">
                <div class="col-md-7">
                    <div class="bg-white p-4 rounded-4 shadow-sm mb-4">
                        <h5 class="fw-bold mb-4"><i class="fa fa-map-marker-alt text-danger me-2"></i> Thông Tin Giao Hàng</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Họ và tên</label>
                                <input type="text" name="fullname" class="form-control" required placeholder="Nhập họ tên người nhận">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Số điện thoại</label>
                                <input type="text" name="phone" class="form-control" required placeholder="Ví dụ: 0912345678">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Địa chỉ nhận hàng (Số nhà, Đường, Phường/Xã, Quận/Huyện)</label>
                                <textarea name="address" class="form-control" rows="3" required placeholder="Nhập địa chỉ chi tiết để shipper giao đến tận nơi"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-4 rounded-4 shadow-sm">
                        <h5 class="fw-bold mb-4"><i class="fa fa-wallet text-danger me-2"></i> Phương Thức Thanh Toán</h5>
                        
                        <label class="payment-box d-flex align-items-center w-100">
                            <input type="radio" name="payment_method" value="COD" class="me-3" checked>
                            <div>
                                <h6 class="fw-bold mb-1">Thanh toán khi nhận hàng (COD)</h6>
                                <small class="text-muted">Nhận hàng kiểm tra rồi mới trả tiền cho Shipper</small>
                            </div>
                            <i class="fa fa-truck ms-auto fs-3 text-secondary"></i>
                        </label>

                        <label class="payment-box d-flex align-items-center w-100">
                            <input type="radio" name="payment_method" value="Chuyển khoản" class="me-3">
                            <div>
                                <h6 class="fw-bold mb-1">Chuyển khoản ngân hàng</h6>
                                <small class="text-muted">Chuyển khoản qua mã QR hoặc STK (Sẽ xác nhận sau)</small>
                            </div>
                            <i class="fa fa-qrcode ms-auto fs-3 text-secondary"></i>
                        </label>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="bg-white p-4 rounded-4 shadow-sm sticky-top" style="top: 20px;">
                        <h5 class="fw-bold mb-4"><i class="fa fa-shopping-bag text-danger me-2"></i> Đơn Hàng Của Bạn</h5>
                        
                        <?php 
                        if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                            foreach($_SESSION['cart'] as $id => $qty) {
                                $res_cart = mysqli_query($conn, "SELECT name, price FROM products WHERE id = $id");
                                if($res_cart && mysqli_num_rows($res_cart) > 0) {
                                    $item = mysqli_fetch_assoc($res_cart);
                        ?>
                                <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-2 me-3"><i class="fa fa-tshirt fs-4 text-muted"></i></div>
                                        <div>
                                            <h6 class="mb-0 fw-bold text-truncate" style="max-width: 150px;" title="<?php echo $item['name']; ?>"><?php echo $item['name']; ?></h6>
                                            <small class="text-muted">Số lượng: <?php echo $qty; ?></small>
                                        </div>
                                    </div>
                                    <span class="fw-bold text-danger"><?php echo number_format($item['price'] * $qty); ?>đ</span>
                                </div>
                        <?php 
                                }
                            }
                        } 
                        ?>

                        <div class="d-flex justify-content-between mb-2 mt-3">
                            <span class="text-muted">Tạm tính</span>
                            <span class="fw-bold"><?php echo number_format($total_price); ?>đ</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                            <span class="text-muted">Phí giao hàng</span>
                            <span class="fw-bold text-success">Miễn phí</span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold fs-5">TỔNG CỘNG</span>
                            <span class="fw-bold fs-4 text-danger"><?php echo number_format($total_price); ?>đ</span>
                        </div>

                        <button type="submit" name="place_order" class="btn w-100 fw-bold py-3 text-white fs-5" style="background: var(--main-color); border-radius: 12px;">
                            ĐẶT HÀNG NGAY
                        </button>
                        <p class="text-center text-muted small mt-3 mb-0">Bằng việc đặt hàng, bạn đồng ý với Điều khoản của chúng tôi</p>
                    </div>
                </div>
            </form>
            
        <?php endif; ?>
    </div>
<?php include 'footer.php'; ?>
</body>
</html>