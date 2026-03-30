<?php
$conn = new mysqli("localhost", "root", "", "links");

$code = $_GET['code'];

$result = $conn->query("SELECT * FROM urls WHERE short_code='$code'");
$row = $result->fetch_assoc();

$url = $row['original_url'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>انتظار...</title>
    <script>
        let time = 15;
        function countdown(){
            document.getElementById("timer").innerHTML = time;
            time--;
            if(time < 0){
                window.location.href = "<?php echo $url; ?>";
            }
        }
        setInterval(countdown, 1000);
    </script>
</head>
<body>

<h2>انتظر <span id="timer">15</span> ثانية...</h2>
<p>جاري تجهيز الرابط...</p>

</body>
</html>