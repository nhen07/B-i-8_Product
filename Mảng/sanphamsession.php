<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    if (!isset($_SESSION['products'])): ?>
        <div class = "product ">
            <div class = "product-item">
                <h3>Áo thun</h3>
                <p>Giá: 200.000 VNĐ</p>
                <img src="https://example.com/ao-thun.jpg" width="100">
            </div>
        </div>
    <?php else: ?>
<p style = "text-align: center;"> Không có sản phẩm nào trong giỏ hàng.</p>
</body>
</html>