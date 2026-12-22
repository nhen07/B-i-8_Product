<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    class Xe {
        public $mau,
        public $tocdo,

        function chay():void{
            echo "Xe đang chạy với tốc độ:"  $this->tocdo . "km/h";
        }
    }
    $xe1 = new Xe();
    $xe1->mau = "Đỏ";
    $xe1->tocdo = 70;
    $xe1->chay();
    ?>
</body>
</html>