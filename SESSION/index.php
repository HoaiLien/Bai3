<?php
session_start();

$_SESSION['products'] = [
   [
        "name" => "Áo dài truyền thống",
        "price" => 350000,
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQoh0o24XTFp43mBmwaHKTbI9rWYaoJlEW6Ts9xtKEigw&s=10"
    ],
    [
        "name" => "Áo dài cách tân",
        "price" => 450000,
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQoh0o24XTFp43mBmwaHKTbI9rWYaoJlEW6Ts9xtKEigw&s=10"
    ],
    [
        "name" => "Áo dài cưới",
        "price" => 1200000,
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQoh0o24XTFp43mBmwaHKTbI9rWYaoJlEW6Ts9xtKEigw&s=10"
    ],
    [
        "name" => "Áo dài học sinh",
        "price" => 250000,
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQoh0o24XTFp43mBmwaHKTbI9rWYaoJlEW6Ts9xtKEigw&s=10"
    ]
];
?>

<style>
.container {
    display: flex;
    gap: 20px;
}

.product {
    width: 25%;
    border: 1px solid #ccc;
    padding: 15px;
    text-align: center;
    border-radius: 10px;
}

.product img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}
</style>

<?php
if (isset($_SESSION['products'])) {
    echo "<div class='container'>";

    foreach ($_SESSION['products'] as $index => $item) {
        echo "<div class='product'>";
        echo "<h3>Sản phẩm " . ($index + 1) . "</h3>";
        echo "<img src='" . $item['image'] . "'>";
        echo "<p>Tên: " . $item['name'] . "</p>";
        echo "<p>Giá: " . number_format($item['price']) . " VNĐ</p>";
        echo "</div>";
    }

    echo "</div>";
}
?>