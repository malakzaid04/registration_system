<?php include 'db.php'; $msg = ""; ?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>تسجيل مستخدم جديد</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="card">
    <h2>📝 إنشاء حساب جديد</h2>
    <form method="post" action="">
      <input class="form-control" type="text" name="username" placeholder="اسم المستخدم" required>
      <input class="form-control" type="email" name="email" placeholder="البريد الإلكتروني" required>
      <input class="form-control" type="password" name="password" placeholder="كلمة المرور" required>
      <button type="submit" name="register">تسجيل</button>
      <a class="btn" href="index.php">لديك حساب؟ تسجيل الدخول</a>
    </form>
    <?php
    if (isset($_POST['register'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        // تحقق إذا البريد موجود
        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $exists = $check->get_result()->num_rows;
        $check->close();
        if($exists){ echo "<div class='alert error'>هذا البريد مسجل مسبقاً.</div>"; }
        else {
          $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
          $stmt->bind_param("sss", $username, $email, $password);
          if ($stmt->execute()) echo "<div class='alert success'>تم التسجيل بنجاح! يمكنك تسجيل الدخول الآن.</div>";
          else echo "<div class='alert error'>حدث خطأ أثناء الحفظ.</div>";
          $stmt->close();
        }
    }
    ?>
  </div>
</div>
</body>
</html>
