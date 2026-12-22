<?php
// Kiểm tra Cookies có tồn tại không
if (
    isset($_COOKIE['fullname']) &&
    isset($_COOKIE['email']) &&
    isset($_COOKIE['address'])
) {
    $fullname = $_COOKIE['fullname'];
    $email = $_COOKIE['email'];
    $address = $_COOKIE['address'];
} else {
    echo "Không tìm thấy thông tin khách hàng!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Customer Information</title>

    <style>
        body {
            background-color: #c5ffff;
            font-family: Arial;
            text-align: center;
        }

        .container {
            background-color: #00bce8;
            border: 3px solid #0099cc;
            color: white;
            margin: 50px;
            padding: 30px;
            font-size: 25px;
        }

        a {
            color: blue;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>THÔNG TIN KHÁCH HÀNG</h2>

        <p>
            Fullname:
            <?php echo htmlspecialchars($fullname); ?>
        </p>
        <p>
            Email:
            <?php echo htmlspecialchars($email); ?>
        </p>
        <p>
            Address:
            <?php echo htmlspecialchars($address); ?>
        </p>
        <a href="cookie.php">Quay lại</a>

    </div>

</body>
</html>