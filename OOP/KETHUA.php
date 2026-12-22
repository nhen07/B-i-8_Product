<?php
// lớp cha
class Person {
    protected $name;
    protected $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function showInfo(): void{
        echo"Họ Tên: $this->name <br>";
        echo"Tuổi: $this->age <br>";
    }
}
// lớp con kế thừa lớp cha Person
class Student extends Person {
    private $studentid;

    public function __construct($name, $age, $studentid) {
        // gọi lại constructor của lớp cha để khởi tạo các thuộc tính name và age
        parent::__construct($name, $age);
        $this->studentid = $studentid;
    }
// ghi đè phương thức showInfo() của lớp cha để hiển thị thông tin sinh viên
    public function showInfo(): void{
        parent::showInfo(); 
        echo"Mã Sinh Viên: $this->studentid <br>";
    }
}
$student = new Student("Nguyễn Văn A", 20, "SV001");
$student->showInfo();
?>