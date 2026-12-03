
<?php

$hk1 = $_POST['hk1'];
$hk2 = $_POST['hk2'];
$namhoc = $_POST['namhoc'];

switch ($namhoc) {
    case 1:
        $dtb = ($hk1 + $hk2) / 2;
        break;

    case 2:
        $dtb = ($hk1 + $hk2) / 3;
        break;
}

switch (true) {
    case ($dtb > 9):
        $xeploai = "Xuất sắc";
        break;

    case ($dtb > 8):
        $xeploai = "Giỏi";
        break;

    case ($dtb > 7):
        $xeploai = "Khá";
        break;

    case ($dtb > 5):
        $xeploai = "Trung bình";
        break;

    default:
        $xeploai = "Yếu";
        break;
}

echo "<h3>KẾT QUẢ</h3>";
echo "Điểm HK1: $hk1 <br>";
echo "Điểm HK2: $hk2 <br>";
echo "Năm học: Năm $namhoc <br>";
echo "Điểm trung bình: " . round($dtb, 2) . "<br>";
echo "Xếp loại: $xeploai";

?>
