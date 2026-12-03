<?php
include "xuly.php";

if (isset($_POST["chao"])) {
    $xinchao = $_POST["chao"];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<?php include "hi.php"; ?>
<body>
    <form action="Hello.php" method="post" name="hello">
        <input type="text" name="chao" placeholder="Nhập lời chào">
        <input type="submit" value="Gửi">

        <p>KQ:
            <?php
                hienthi();
            ?>
        </p>
    </form>
</body>

</html>