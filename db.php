<?php
$conn = mysqli_connect("localhost", "root", "", "shop_fashion");

if (!$conn) {
    die("Lỗi kết nối CSDL: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8"); // Chống lỗi font tiếng Việt
?>