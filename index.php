<?php 
    // ประกาศฟังก์ชันก่อนเรียกใช้
    function myFooter($myname){
        echo "<footer><hr>";
        echo "<p>PHP Built-in Function Example &copy; 2024 </p>";
        echo "<p>สร้างโดย: $myname</p>";
        echo "</footer>";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Built-in Function ฟังก์ชันที่มีพร้อมใช้ใน PHP</title>
</head>
<body>
    <h1>PHP Built-in Function ฟังก์ชันที่มีพร้อมใช้ใน php</h1>

    <h2>ทดสอบการใช้ function date()</h2>
    <?php
        echo " วันนี้วันที่ " . date("d/m/Y") . "<br>";
        echo " เวลาปัจจุบัน " . date("H:i:sa") . "<br>";
        echo " วันนี้เป็นวัน " . date("l") . "<br>";
    ?>

    <h2>ทดสอบการใช้ function date_diff</h2>
    <?php
        $date1 = date_create("2003-06-20");
        $date2 = date_create('now');
        $diff = date_diff($date1, $date2);

        echo "จำนวนวันระหว่างวันที่ 20 มิถุนายน 2003 ถึงปัจจุบัน คือ "
              . $diff->days . " วัน<br>";

        echo "หรือเท่ากับ " . $diff->y . " ปี, "
                           . $diff->m . " เดือน, "
                           . $diff->d . " วัน<br>";
    ?>

    <h2>ทดสอบการใช้ Math function</h2>
    <?php
        $num1 = 10.7;
        $num2 = 15.3;
        $pi = 3.14159;

        echo "ค่าปัดขึ้นของ $num1 คือ " . ceil($num1) . "<br>";
        echo "ค่าปัดลงของ $num2 คือ " . floor($num2) . "<br>";
        echo "ค่าของ pi ปัดเป็นทศนิยม 2 ตำแหน่ง คือ " . round($pi, 2) . "<br>";
        echo "ค่าของ pi คือ " . pi() . "<br>";
        echo "ค่ายกกำลัง 3 ของ 5 คือ " . pow(5, 3) . "<br>";
        echo "ค่ารากที่สองของ 49 คือ " . sqrt(49) . "<br>";
        echo "ค่าสุ่มระหว่าง 1-100: " . rand(1, 100) . "<br>";
        echo "ค่าสุ่มระหว่าง 50-150: " . rand(50, 150) . "<br>";
        echo "ค่าสุ่มตัวเลขใดๆ: " . rand() . "<br>";

        $arr = array(3, 5, 1, 8, 2);
        echo "ค่าสูงสุดใน Array คือ " . max($arr) . "<br>";
        echo "ค่าต่ำสุดใน Array คือ " . min($arr) . "<br>";
    ?>

    <h2>ทดสอบการใช้ String Function</h2>
    <?php
        $str = "Hello PHP Function";
        echo "ความยาวของสตริง '$str' คือ " . strlen($str) . " ตัวอักษร<br>";
        echo "เป็นตัวพิมพ์ใหญ่: " . strtoupper($str) . "<br>";
        echo "เป็นตัวพิมพ์เล็ก: " . strtolower($str) . "<br>";
        echo "ตัวแรกเป็นตัวใหญ่: " . ucfirst($str) . "<br>";
        echo "ตัวแรกของทุกคำเป็นตัวใหญ่: " . ucwords($str) . "<br>";

        $substr = "PHP";
        echo "ตำแหน่งของคำว่า '$substr' คือ " . strpos($str, $substr) . "<br>";

        $replace = str_replace("Function", "ฟังก์ชัน", $str);
        echo "แทนที่ Function → ฟังก์ชัน: $replace<br>";

        $str2 = "   PHP   Function   with   Spaces   ";
        echo "ก่อน trim: '" . $str2 . "'<br>";
        echo "หลัง trim: '" . trim($str2) . "'<br>";
    ?>
    <?php myFooter("Krissanatep Chaiyawech"); ?>
</body>
</html>
