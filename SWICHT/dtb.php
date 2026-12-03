<?php include "xuly.php"; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tính điểm</title>
</head>
<body>

<h2>FORM TÍNH ĐIỂM TRUNG BÌNH</h2>

<form action="index.php" method="post">

    Điểm HK1:
    <input type="number" name="hk1" step="0.1" required>
    <br><br>

    Điểm HK2:
    <input type="number" name="hk2" step="0.1" required>
    <br><br>

    Năm học:
    <select name="namhoc">
        <option value="1">Năm 1</option>
        <option value="2">Năm 2</option>
    </select>
    <br><br>

    <button type="submit" name="tinh">Tính điểm</button>

</form>

<?php
if (isset($_POST['tinh'])) {
    include "xuly.php";
}
?>

</body>
</html>
