<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    class Student{
        public string  $id,
        public string $name,
        public int $age,

        public function showInfo():void{
            echo"{$this->id} - {$this->name} - {$this->age}";
        }
    }
    $sv1 = new Student();
    $sv1->id = "001";
    $sv1->name = "Nhen";
    $sv1->age = 20;
    $sv1->showInfo();
    ?>
</body>
</html>