
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>สวัสดีชาวโลก</h1>
    <p>นี่คือหน้าเว็บตัวอย่างที่ใช้ภาษา PHP</p>
    <?php
        echo "<p>วันนี้วันที่: " . date("d/m/Y") . "</p>";
    ?>
</body>
</html>

<?php
$productName = 'เสื้อยืด';
$price = 650;

echo '<h1>Product</h1>';
echo '<p>ชื่อสินค้า' . $productName . '</p>';
echo '<p>ราคาสินค้า' . $price . ' Baht</p>';
?>

<?php
$name = 'Mouse';
echo '$name';
echo "<br>";
echo "$name";
echo "<br>";
echo 'Product: ' . $name;
?>
echo 
<?php
$value = 100;
var_dump($value);
echo '<br>';

$value = 99.50;
var_dump($value);
echo '<br>';

$value = 'PHP';
var_dump($value);



var_dump(5 == '5');
var_dump(5 === '5');
?>

<?php
$products = ['Keyboard', 'Mouse'];

$products[] = 'Monitor';
$products[1] = 'Wireless Mouse';

echo '<pre>';
print_r($products);
echo '</pre>';
?>
<?php
showTitle("สวัดดีครับ");
showTitle("โปรโมชั่นลดราคาวันนี้");
showTitle("สินค้าขายดีเดือนนี้");
echo showTitle2("ข่าวสาร");
echo showTitle2("ติดต่อเรา");



function showTitle($title) {
    echo "<h1>$title</h1>";
}
function showTitle2($title):string {
   return "<h1>$title</h1>";
}

?>

<?php

// Celsius to Fahrenheit
function celsiusToFahrenheit($celsius) {
    return ($celsius * 9 / 5) + 32;
}

// Fahrenheit to Celsius
function fahrenheitToCelsius($fahrenheit) {
    return ($fahrenheit - 32) * 5 / 9;
}

// Input temperature
$celsius = 37;
$fahrenheit = 100;

// Display results
echo "<h2>Temperature Conversion</h2>";

echo "Celsius: " . $celsius . " °C<br>";
echo "Fahrenheit: " . celsiusToFahrenheit($celsius) . " °F<br>";

echo "<hr>";

echo "Fahrenheit: " . $fahrenheit . " °F<br>";
echo "Celsius: " . fahrenheitToCelsius($fahrenheit) . " °C<br>";

?>

</body>
</html>
