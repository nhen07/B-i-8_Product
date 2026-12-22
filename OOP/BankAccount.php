<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    class BankAcount {
        private float $balance = 0;
        public function deposit(float $amount): void {
            if ($amount <= 0) {
                throw new Exception("Số tiền gửi phải lớn hơn 0");
            }
            $this->balance += $amount;
            // $this ->balance = $this->balance + $amount;
        }
        public function getBalance(): float {
            return $this->balance;
        }
    }
    $naptien = new BankAcount();
    $naptien->deposit(1000);
    $sodu = $naptien->getBalance();
    echo "Số dư hiện tại: $sodu";
    ?>
</body>
</html>