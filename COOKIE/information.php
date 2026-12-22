<?php
$infor = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Tạo 1 mảng để lưu 3 thông tin
    $infor = [
        "fullname" => $_POST["fullname"],
        "email"    => $_POST["email"],
        "address"  => $_POST["address"]
    ];

    // Cookie chỉ lưu được chuỗi nên dùng json_encode() để đổi mảng thành chuỗi
    $chuoi = json_encode($infor);

    setcookie("user_info", $chuoi, time() + 3600, "/");
}
// 2. Nếu chưa bấm Submit nhưng đã có cookie từ trước thì đọc ra
elseif (isset($_COOKIE["user_info"])) {
    // Dùng json_decode(..., true) để đổi chuỗi ngược lại thành mảng
    $infor = json_decode($_COOKIE["user_info"], true);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Information Login</title>
</head>
<body>

    <form action="" method="post">
        <table>
            <tr>
                <th colspan="2">INFORMATION LOGIN</th>
            </tr>
            <tr>
                <td>Fullname:</td>
                <td><input type="text" name="fullname" value="<?php echo $infor['fullname'] ?? ''; ?>" required></td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><input type="email" name="email" value="<?php echo $infor['email'] ?? ''; ?>" required></td>
            </tr>
            <tr>
                <td>Address:</td>
                <td><input type="text" name="address" value="<?php echo $infor['address'] ?? ''; ?>" required></td>
            </tr>
            <tr>
                <td colspan="2" align="center">
                    <input type="submit" value="Submit">
                </td>
            </tr>
        </table>
    </form>

    <br>

    <?php if (!empty($infor)) { ?>
        <table>
            <tr>
                <td align="center">
                    Thông tin khách hàng:<br>
                    <?php echo $infor['fullname'] . " - " . $infor['email'] . " - " . $infor['address']; ?><br>
                    <a href="information.php">Click here!</a>
                </td>
            </tr>
        </table>
    <?php } ?>

</body>
</html>