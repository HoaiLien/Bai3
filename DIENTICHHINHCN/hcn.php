 <?php include 'xuly.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action=" " method="post">
        <label for="length">Chiều dài:</label>
        <input type="number" name="length" id="length" required><br><br>
        <label for="width">Chiều rộng:</label>
        <input type="number" name="width" id="width" required><br><br>
        <label for="area">Diện tích: </label>
        <input type="text" name="area" id="area" value="<?php echo $area; ?>" readonly><br><br>
        <input type="submit" value="Tính diện tích">
        <p name="kq">
            Kết quả
            <?php echo $thongbao; ?>
        </p>
    </form>
</body>
</html>