<?php
$servername = "localhost";
$username = "root";   // افتراضي في XAMPP
$password = "";       // كلمة مرور فارغة
$dbname = "registration_system";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}
mysqli_set_charset($conn, "utf8mb4");
?>
