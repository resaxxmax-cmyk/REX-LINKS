<?php
$conn = new mysqli("localhost", "root", "", "links");

$url = $_POST['url'];

// توليد كود عشوائي
$code = substr(md5(time()), 0, 6);

// حفظ في قاعدة البيانات
$sql = "INSERT INTO urls (original_url, short_code) VALUES ('$url', '$code')";
$conn->query($sql);

// عرض الرابط المختصر
echo "رابطك المختصر:<br>";
echo "<a href='redirect.php?code=$code'>اضغط هنا</a>";
?>