<?php include 'db.php'; session_start(); 
if(isset($_SESSION['user'])){ header("Location: dashboard.php"); exit; }
$msg = "";
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];
            header("Location: dashboard.php"); exit;
        } else { $msg = "<div class='alert error'>كلمة المرور غير صحيحة.</div>"; }
    } else { $msg = "<div class='alert error'>المستخدم غير موجود.</div>"; }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>تسجيل الدخول - نظام التسجيل</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="card">
    <h2>🔐 تسجيل الدخول</h2>
    <form method="post" action="">
      <input class="form-control" type="email" name="email" placeholder="البريد الإلكتروني" required>
      <input class="form-control" type="password" name="password" placeholder="كلمة المرور" required>
      <button type="submit" name="login">دخول</button>
      <div class="small">ليس لديك حساب؟ <a class="btn" href="register.php">إنشاء حساب</a></div>
    </form>
    <?php echo $msg; ?>
  </div>
  <footer>نظام تسجيل بسيط باستخدام PHP + MySQL</footer>
</div>
</body>
</html>
