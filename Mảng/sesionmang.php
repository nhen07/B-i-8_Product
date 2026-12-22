<?php
session_start();
$_SESSION["students"] = [
    [
        "name" => "Linh",
        "age" => 21,
    ],
    [
        "name" => "Nhật",
        "age" => 19,
    ],
    [
        "name" => "XaRo",
        "age" => 19,
    ],
];
foreach ($_SESSION["students"] as $index => $student) {
    echo "Sv" . ($index + 1) . ":<br>";
    echo "Tên: " . $student["name"] . "<br>";
    echo "Tuổi: " . $student["age"] . "<br>";
    echo "<br>";
}
?>
