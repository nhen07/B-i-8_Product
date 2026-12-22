<?php
class SinhVien{

    private string $ten;
    private float $diem = 0;

    public function setTen(string $ten): void{
        $this->ten = trim($ten);          // xử lý trước khi gán
    }

    public function getTen(): string{
        return $this->ten;
    }

    public function setDiem(float $diem): void{
        if ($diem < 0 || $diem > 10) {    // kiểm tra dữ liệu hợp lệ
            throw new InvalidArgumentException("Điểm phải từ 0 đến 10");
        }
        $this->diem = $diem;
    }

    public function getDiem(): float{
        return $this->diem;
    }
}

$sv = new SinhVien();
$sv->setTen("  Nguyễn Văn A ");
$sv->setDiem(8.5);
echo $sv->getTen(); 
echo $sv->getDiem();  
?>