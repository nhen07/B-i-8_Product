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
        publu function __construct(
            public string  $id,
            public string $name,
            public int $age
        )
        {
            if ($age <0) {
                throw new Exception("Tuổi không hợp lệ");
            }
        }
    }
    $studet = new Student("001", "Nhen", 20);
    echo"{$studet->id} - {$studet->name} - {$studet->age}";
    ?>
</body>
</html>