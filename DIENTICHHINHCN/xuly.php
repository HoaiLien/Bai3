
 <?php
 $area = 0;
 $length = 0;
 $width = 0;
 $thongbao = "";
         ($_SERVER["REQUEST_METHOD"] == "POST") {
            $length = $_POST["length"];
            $width = $_POST["width"];
            $area = $length * $width;
            switch($area>50){
                case true:
                    $thongbao = "Diện tích lớn quá";
                    break;
                case false:
                    $thongbao = "Diện tích vừa đủ";
                    break;
                default:
                    $thongbao = "Diện tích nhỏ quá";
            }
            
        }
    ?>