<?php
class TaiKhoan
{
    private $email;

    public function setEmail($value)
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Email không hợp lệ");
        }
        $this->email = $value;
    }

    public function getEmail()
    {
        return $this->email;
    }
}

$tk = new TaiKhoan();
$tk->setEmail("nhenho2007@gmail.com");  
echo $tk->getEmail();  
?>