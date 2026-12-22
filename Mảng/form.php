<?php
session_start();

// Tạo mảng rỗng 
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [];
}
$products = $_SESSION['products'];

// 1. THÊM sản phẩm (dùng array_push)
if (isset($_POST['btnAdd'])) {
    $sp = [
        'id'    => $_POST['id'],
        'name'  => $_POST['name'],
        'image' => $_POST['image'],
        'price' => $_POST['price']
    ];
    array_push($products, $sp);
}

// 2. SỬA sản phẩm theo vị trí tìm được
if (isset($_POST['btnUpdate'])) {
    $vitri = timViTri($products, $_POST['id']);
    if ($vitri != -1) {
        $products[$vitri]['name']  = $_POST['name'];
        $products[$vitri]['image'] = $_POST['image'];
        $products[$vitri]['price'] = $_POST['price'];
    }
}

// 3. XÓA ở giữa theo id (dùng hàm tìm vị trí + array_splice)
if (isset($_POST['btnDelete'])) {
    $vitri = timViTri($products, $_POST['deleteId']);
    if ($vitri != -1) {
        array_splice($products, $vitri, 1);
    }
}
// Lưu lại mảng vào session
$_SESSION['products'] = $products;

if (isset($_GET['edit'])) {
    $vitri = timViTri($products, $_GET['edit']);
    if ($vitri != -1) {
        $id = $products[$vitri]['id'];
        $name = $products[$vitri]['name'];
        $image = $products[$vitri]['image'];
        $price = $products[$vitri]['price'];
        $dangSua = true;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
</head>
<body>
    <h2>Sản phẩm </h2>
    <form action="form.php" method="post">
        ID: <input type="text" name="id" value="<?php echo $id; ?>" required><br><br>
        Tên: <input type="text" name="name" value="<?php echo $name; ?>" required><br><br>
        Image: <input type="text" name="image" value="<?php echo $image; ?>" required><br><br>
        Giá: <input type="text" name="price" value="<?php echo $price; ?>" required><br><br>

        <?php if ($dangSua == true) { ?>
            <input type="submit" name="btnUpdate" value="Cập nhật">
            <a href="form.php">Hủy</a>
        <?php } else { ?>
            <input type="submit" name="btnAdd" value="Thêm">
        <?php } ?>
    </form>

    <br>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Image</th>
            <th>Giá</th>
            <th>Thao tác</th>
        </tr>

        <?php foreach ($products as $p) { ?>
            <tr>
                <td><?php echo $p['id']; ?></td>
                <td><?php echo $p['name']; ?></td>
                <td><img src="<?php echo $p['image']; ?>" width="80"></td>
                <td><?php echo $p['price']; ?></td>
                <td>
                    <a href="form.php?edit=<?php echo $p['id']; ?>">Sửa</a>
                    <form action="form.php" method="post" style="display:inline;">
                        <input type="hidden" name="deleteId" value="<?php echo $p['id']; ?>">
                        <input type="submit" name="btnDelete" value="Xóa">
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>

</body>
</html>
