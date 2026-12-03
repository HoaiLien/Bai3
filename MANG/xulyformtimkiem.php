<?php
$traicay = array("Táo", "Cam", "Xoài", "Dưa hấu", "Nho");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $search = $_POST["search"];
    $found = false;

    foreach ($traicay as $value) {
        if (in_array(needle: $search, haystack: $traicay)) {
            echo "Tìm thấy: " . $value;
            $found = true;
            break;
        }
    }

    if (!$found) {
        echo "Không tìm thấy: " . $search;
    }
}
?>