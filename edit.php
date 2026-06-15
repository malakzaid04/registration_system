<?php include 'db.php'; session_start();
if(!isset($_SESSION['user'])){ header("Location: index.php"); exit; }
if(!isset($_GET['id']) || !ctype_digit($_GET['id'])){ header("Location: dashboard.php"); exit; }
$id = intval($_GET['id']);
$msg = "";

$stmt = $conn->prepare("SELECT username, email FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
if(!$user){ header("Location: dashboard.php"); exit; }

if(isset($_POST['update'])){
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $stmt = $conn->prepare("UPDATE users SET username=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $username, $email, $id);
    if($stmt->execute()) { $msg = "<div class='alert success'>تم تحديث البيانات بنجاح.</div>"; }
    else { $msg = "<div class='alert error'>حدث خطأ أثناء التحديث.</div>"; }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>تعديل مستخدم</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <div class="card">
    <h2>✏ تعديل بيانات المستخدم</h2>
    <form method="post">
      <input class="form-control" type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
      <input class="form-control" type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
      <button type="submit" name="update">حفظ التعديلات</button>
      <a class="btn" href="dashboard.php">رجوع</a>
    </form>
    <?php echo $msg; ?>
  </div>
</div>
</body>
</html>
